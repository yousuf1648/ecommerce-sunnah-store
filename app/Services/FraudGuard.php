<?php

namespace App\Services;

use App\BlockedNumber;
use App\Order;
use Illuminate\Http\Request;

/**
 * Fake-order protection.
 *
 * check() runs before an order is saved: it refuses blocked numbers/IPs and
 * phones/IPs ordering too often, and otherwise returns a risk score + reasons
 * that stamp() writes onto the order so admin sees a badge.
 */
class FraudGuard
{
    /** score per signal */
    const SCORES = [
        'past_cancel' => 40,
        'open_order' => 20,
        'many_phones_one_ip' => 30,
        'short_address' => 15,
        'odd_name' => 10,
        'delivered_before' => -30,
        'advance_paid' => -40,
    ];

    /** Bengali text shown to admin for each flag */
    public static function label($flag)
    {
        $labels = [
            'past_cancel' => 'আগে অর্ডার বাতিল/ফেরত হয়েছে',
            'open_order' => 'এই নম্বরে আরেকটি অর্ডার চলমান',
            'many_phones_one_ip' => 'একই IP থেকে ভিন্ন নম্বরে অর্ডার',
            'short_address' => 'ঠিকানা অসম্পূর্ণ',
            'odd_name' => 'নাম সন্দেহজনক',
            'delivered_before' => 'আগে সফলভাবে ডেলিভারি নিয়েছেন',
            'advance_paid' => 'অগ্রিম পেমেন্ট করেছেন',
        ];
        return isset($labels[$flag]) ? $labels[$flag] : $flag;
    }

    /**
     * @return array ['blocked' => bool, 'message' => string|null, 'score' => int, 'flags' => string[]]
     */
    public static function check(Request $request, $phone, $name, $address, $advancePaid = false)
    {
        $ip = $request->ip();

        $blocked = BlockedNumber::where('phone', $phone)
            ->orWhere(function ($q) use ($ip) {
                $q->whereNotNull('ip')->where('ip', $ip);
            })->exists();
        if ($blocked) {
            return self::refuse('দুঃখিত, এই নম্বর থেকে অর্ডার নেওয়া যাচ্ছে না। প্রয়োজনে আমাদের হটলাইনে কল করুন।');
        }

        $site = website();
        $limit = $site ? (int) $site->fraud_phone_limit : 3;
        if ($limit > 0) {
            $since = now()->subDay();
            if (Order::where('phone', $phone)->where('created_at', '>=', $since)->count() >= $limit) {
                return self::refuse('এই নম্বর থেকে ২৪ ঘণ্টায় অনেকগুলো অর্ডার হয়েছে। নতুন অর্ডারের জন্য আমাদের হটলাইনে কল করুন।');
            }
            // an IP may place a few more (shared mobile-data IPs are common in BD)
            if ($ip && Order::where('ip', $ip)->where('created_at', '>=', $since)->count() >= $limit * 3) {
                return self::refuse('অল্প সময়ে অনেকগুলো অর্ডার হয়েছে। কিছুক্ষণ পরে আবার চেষ্টা করুন অথবা হটলাইনে কল করুন।');
            }
        }

        $flags = [];
        $history = self::history($phone);

        if ($history['returned'] > 0) {
            $flags[] = 'past_cancel';
        }
        if ($history['open'] > 0) {
            $flags[] = 'open_order';
        }
        if ($history['delivered'] > 0) {
            $flags[] = 'delivered_before';
        }
        if ($ip && Order::where('ip', $ip)->where('phone', '!=', $phone)
                ->where('created_at', '>=', now()->subDay())->exists()) {
            $flags[] = 'many_phones_one_ip';
        }
        if (self::looksFake($address, 10)) {
            $flags[] = 'short_address';
        }
        if (self::looksFake($name, 3) || preg_match('/\d{3,}/', (string) $name)) {
            $flags[] = 'odd_name';
        }
        if ($advancePaid) {
            $flags[] = 'advance_paid';
        }

        $score = 0;
        foreach ($flags as $f) {
            $score += self::SCORES[$f];
        }

        return ['blocked' => false, 'message' => null, 'score' => max(0, min(100, $score)), 'flags' => $flags];
    }

    /** Write the check result and request info onto a new order (before save). */
    public static function stamp(Order $order, Request $request, array $result)
    {
        $order->ip = $request->ip();
        $order->user_agent = mb_substr((string) $request->userAgent(), 0, 255);
        $order->risk_score = $result['score'];
        $order->risk_flags = json_encode($result['flags']);
    }

    /**
     * Past orders of a phone number.
     * @return array total, delivered (Successed), returned (Canceled/Return/Refund), open (Pending/Confirmed)
     */
    public static function history($phone, $exceptOrderId = null)
    {
        $q = Order::where('phone', $phone);
        if ($exceptOrderId) {
            $q->where('id', '!=', $exceptOrderId);
        }
        $counts = $q->selectRaw('order_status, count(*) as c')->groupBy('order_status')->pluck('c', 'order_status');
        return self::summarize($counts->all());
    }

    /**
     * Histories for many phones in one query (order lists).
     * @return array phone => history array
     */
    public static function histories(array $phones)
    {
        $rows = Order::whereIn('phone', array_unique($phones))
            ->selectRaw('phone, order_status, count(*) as c')
            ->groupBy('phone', 'order_status')->get();
        $by = [];
        foreach ($rows as $r) {
            $by[$r->phone][$r->order_status] = $r->c;
        }
        $out = [];
        foreach ($phones as $p) {
            $out[$p] = self::summarize(isset($by[$p]) ? $by[$p] : []);
        }
        return $out;
    }

    private static function summarize(array $counts)
    {
        $get = function ($k) use ($counts) {
            return isset($counts[$k]) ? (int) $counts[$k] : 0;
        };
        return [
            'total' => array_sum(array_map('intval', $counts)),
            'delivered' => $get('Successed'),
            'returned' => $get('Canceled') + $get('Return') + $get('Refund'),
            'open' => $get('Pending') + $get('Confirmed'),
        ];
    }

    /** too short, or junk like "test", "asdf", "aaaa" */
    private static function looksFake($text, $minLength)
    {
        $t = trim(mb_strtolower((string) $text));
        if (mb_strlen($t) < $minLength) {
            return true;
        }
        if (preg_match('/\b(test|asdf|qwerty|abc|xyz|demo|fake)\b/u', $t)) {
            return true;
        }
        // one character repeated, e.g. "aaaaaa"
        $chars = preg_split('//u', preg_replace('/\s+/u', '', $t), -1, PREG_SPLIT_NO_EMPTY);
        return count(array_unique($chars)) <= 2;
    }

    private static function refuse($message)
    {
        return ['blocked' => true, 'message' => $message, 'score' => 0, 'flags' => []];
    }
}

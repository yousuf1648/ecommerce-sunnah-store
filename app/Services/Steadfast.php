<?php

namespace App\Services;

use App\Order;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

/**
 * Steadfast Courier merchant API (V1).
 * Keys are set in admin > Courier & Fraud settings (websites table).
 */
class Steadfast
{
    const BASE_URL = 'https://portal.packzy.com/api/v1';

    /** delivery_status => Bengali label */
    const STATUS_LABELS = [
        'pending' => 'কুরিয়ারে পেন্ডিং',
        'in_review' => 'রিভিউতে আছে',
        'hold' => 'হোল্ড',
        'delivered_approval_pending' => 'ডেলিভারড (অনুমোদন বাকি)',
        'partial_delivered_approval_pending' => 'আংশিক ডেলিভারড (অনুমোদন বাকি)',
        'cancelled_approval_pending' => 'বাতিল (অনুমোদন বাকি)',
        'unknown_approval_pending' => 'অজানা (অনুমোদন বাকি)',
        'delivered' => 'ডেলিভারড',
        'partial_delivered' => 'আংশিক ডেলিভারড',
        'cancelled' => 'বাতিল/ফেরত',
        'unknown' => 'অজানা',
    ];

    /** courier statuses after which nothing changes any more */
    const FINAL_STATUSES = ['delivered', 'partial_delivered', 'cancelled'];

    public static function configured()
    {
        $site = website();
        return $site && $site->steadfast_api_key && $site->steadfast_secret_key;
    }

    public static function label($status)
    {
        return isset(self::STATUS_LABELS[$status]) ? self::STATUS_LABELS[$status] : $status;
    }

    /**
     * Create a consignment for the order and save its ids on the order.
     * @return array [bool ok, string message]
     */
    public static function send(Order $order)
    {
        if ($order->consignment_id) {
            return [false, $order->order_code . ': আগেই কুরিয়ারে পাঠানো হয়েছে।'];
        }

        $items = $order->items()->get()->map(function ($i) {
            return $i->title . ' x' . $i->quantity;
        })->implode(', ');

        $body = [
            'invoice' => preg_replace('/[^A-Za-z0-9_-]/', '', $order->order_code),
            'recipient_name' => mb_substr($order->name, 0, 100),
            'recipient_phone' => normalize_phone($order->phone),
            'recipient_address' => mb_substr(preg_replace('/\s+/u', ' ', $order->address), 0, 250),
            'cod_amount' => (int) round($order->due()),
            'note' => mb_substr((string) $order->comments, 0, 250),
            'item_description' => mb_substr($items, 0, 250),
        ];

        $res = self::request('POST', '/create_order', $body);
        if (!$res || !isset($res['consignment']['consignment_id'])) {
            $msg = isset($res['message']) ? $res['message'] : 'Steadfast থেকে সঠিক উত্তর পাওয়া যায়নি।';
            if (isset($res['errors'])) {
                $msg .= ' ' . json_encode($res['errors'], JSON_UNESCAPED_UNICODE);
            }
            return [false, $order->order_code . ': ' . $msg];
        }

        $c = $res['consignment'];
        $order->courier = 'Steadfast';
        $order->consignment_id = (string) $c['consignment_id'];
        $order->tracking_code = isset($c['tracking_code']) ? $c['tracking_code'] : null;
        $order->courier_status = isset($c['status']) ? $c['status'] : 'in_review';
        $order->courier_sent_at = now();
        $order->save();

        return [true, $order->order_code . ': কুরিয়ারে পাঠানো হয়েছে (Tracking ' . $order->tracking_code . ')।'];
    }

    /** Latest delivery_status for the order, saved on it. Returns the status or null. */
    public static function refresh(Order $order)
    {
        if (!$order->consignment_id) {
            return null;
        }
        $res = self::request('GET', '/status_by_cid/' . urlencode($order->consignment_id));
        if (!$res || !isset($res['delivery_status'])) {
            return null;
        }
        $order->courier_status = $res['delivery_status'];
        $order->save();
        return $order->courier_status;
    }

    /** Current Steadfast balance, or null when it cannot be read. */
    public static function balance()
    {
        $res = self::request('GET', '/get_balance');
        return isset($res['current_balance']) ? $res['current_balance'] : null;
    }

    private static function request($method, $path, array $body = null)
    {
        $site = website();
        if (!self::configured()) {
            return ['message' => 'Steadfast API key দেওয়া হয়নি (Courier & Fraud settings)।'];
        }

        $options = [
            'headers' => [
                'Api-Key' => $site->steadfast_api_key,
                'Secret-Key' => $site->steadfast_secret_key,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'timeout' => 20,
            'connect_timeout' => 8,
            'http_errors' => false,
        ];
        if ($body !== null) {
            $options['json'] = $body;
        }

        try {
            $response = (new Client())->request($method, self::BASE_URL . $path, $options);
            $data = json_decode((string) $response->getBody(), true);
            if ($response->getStatusCode() >= 300) {
                Log::warning('Steadfast API error', ['path' => $path, 'status' => $response->getStatusCode(), 'body' => $data]);
            }
            return is_array($data) ? $data : ['message' => 'HTTP ' . $response->getStatusCode()];
        } catch (\Exception $e) {
            Log::warning('Steadfast API failed', ['path' => $path, 'error' => $e->getMessage()]);
            return ['message' => 'Steadfast-এর সাথে সংযোগ হয়নি: ' . $e->getMessage()];
        }
    }
}

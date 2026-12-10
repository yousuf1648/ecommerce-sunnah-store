<?php

namespace App\Services;

use App\Order;

/**
 * One place to change an order's status: saves it, keeps stock in step
 * and sends the customer SMS for that status.
 */
class OrderStatus
{
    const ALL = ['Pending', 'Confirmed', 'Delivered', 'Successed', 'Return', 'Refund', 'Canceled'];

    public static function change(Order $order, $status, $sendSms = true)
    {
        if ($order->order_status === $status) {
            return;
        }

        if ($status == 'Successed') {
            $order->status = 'Paid';
        }
        $order->order_status = $status;
        $order->save();

        Stock::syncWithStatus($order);

        if ($sendSms && ($message = self::smsFor($order, $status))) {
            sms_send($order->phone, $message);
        }
    }

    private static function smsFor(Order $order, $status)
    {
        switch ($status) {
            case 'Confirmed':
                return "প্রিয় গ্রাহক,\nঅভিনন্দন!\nআপনার অর্ডার নং " . $order->order_code . " কনফার্ম করা হয়েছে এবং শীঘ্রই ডেলিভারী করা হবে।\n " . sms_title();
            case 'Canceled':
                return "প্রিয় গ্রাহক,\nআপনি " . sms_title() . "-এ একটি অর্ডার করেছেন কিন্তু এডভান্স না করায় অর্ডারটি বাতিল করা হয়েছে।\nঅনুগ্রহ করে পূণরায় অর্ডার করুন।";
            case 'Delivered':
                $msg = "প্রিয় গ্রাহক,\nআপনার অর্ডারটি সফলভাবে আমাদের কুরিয়ার এজেন্সী এর কাছে হস্তান্তর করা  হয়েছে।\n";
                if ($order->tracking_code) {
                    $msg .= "ট্র্যাকিং কোড: " . $order->tracking_code . "\n";
                }
                return $msg . " " . sms_title() . "-এ শপিং করার জন্য অনেক ধন্যবাদ!";
            case 'Refund':
                return "প্রিয় গ্রাহক,\nআপনার অর্ডার নং " . $order->order_code . " স্টক শেষ হয়ে যাওয়ায় রিফান্ড করা হয়েছে!\n " . sms_title();
        }
        return null;
    }
}

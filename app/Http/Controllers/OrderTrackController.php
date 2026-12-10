<?php

namespace App\Http\Controllers;

use App\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class OrderTrackController extends Controller
{
    // Signed link to a customer's invoice; only someone who was given the link can open it
    public static function invoice_url(Order $order)
    {
        return URL::signedRoute('order_invoice', ['order' => $order->id]);
    }

    public function track(Request $request)
    {
        $title = 'Track Order';
        return view('track_order', compact('title'));
    }

    public function track_result(Request $request)
    {
        $this->validate($request, [
            'phone' => 'required|string|max:20',
            'order_code' => 'required|string|max:30',
        ]);

        $title = 'Track Order';
        $code = strtoupper(ltrim(trim($request->order_code), '#'));
        $order = Order::where('order_code', $code)->first();

        if (!$order || $this->phone_key($order->phone) !== $this->phone_key($request->phone)) {
            $order = null;
            $error = 'এই ফোন নম্বর ও অর্ডার আইডি দিয়ে কোনো অর্ডার পাওয়া যায়নি। আবার দেখে লিখুন।';
            return view('track_order', compact('title', 'order', 'error'));
        }

        $invoice_url = self::invoice_url($order);
        return view('track_order', compact('title', 'order', 'invoice_url'));
    }

    public function invoice(Request $request, $order)
    {
        $order = Order::findOrFail($order);
        $title = 'Invoice #' . $order->order_code;
        $public_view = true;

        return view('admin.order.cash_memo', compact('title', 'order', 'public_view'));
    }

    // Compare phones by their last 10 digits, so 017..., 88017... and +88017... all match
    private function phone_key($phone)
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        return substr($digits, -10);
    }
}

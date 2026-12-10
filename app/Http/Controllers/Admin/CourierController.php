<?php

namespace App\Http\Controllers\Admin;

use App\Order;
use App\Website;
use App\Services\OrderStatus;
use App\Services\Steadfast;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CourierController extends Controller
{
    /**
     * Send one order to Steadfast. A Pending/Confirmed order becomes "Delivered"
     * (handed to courier), which also sends the customer the tracking SMS.
     */
    public function send(Order $order)
    {
        list($ok, $message) = $this->sendOne($order);
        $ok ? Toastr::success($message, 'Courier') : Toastr::error($message, 'Courier');
        return redirect()->back();
    }

    public function bulkSend(Request $request)
    {
        $ids = array_filter(array_map('intval', (array) $request->order_ids));
        if (!$ids) {
            Toastr::error('কোনো অর্ডার সিলেক্ট করা হয়নি।', 'Courier');
            return redirect()->back();
        }

        $sent = 0;
        $errors = [];
        foreach (Order::whereIn('id', $ids)->get() as $order) {
            list($ok, $message) = $this->sendOne($order);
            $ok ? $sent++ : $errors[] = $message;
        }

        if ($sent) {
            Toastr::success($sent . 'টি অর্ডার কুরিয়ারে পাঠানো হয়েছে।', 'Courier');
        }
        foreach (array_slice($errors, 0, 5) as $e) {
            Toastr::error($e, 'Courier');
        }
        return redirect()->back();
    }

    private function sendOne(Order $order)
    {
        if (in_array($order->order_status, Order::STOCK_RETURN_STATUSES)) {
            return [false, $order->order_code . ': বাতিল/ফেরত অর্ডার পাঠানো যায় না।'];
        }
        $result = Steadfast::send($order);
        if ($result[0] && in_array($order->order_status, ['Pending', 'Confirmed'])) {
            OrderStatus::change($order, 'Delivered');
        }
        return $result;
    }

    public function sync(Order $order)
    {
        $status = Steadfast::refresh($order);
        if ($status === null) {
            Toastr::error('Steadfast থেকে স্ট্যাটাস আনা যায়নি।', 'Courier');
        } else {
            $this->applyCourierStatus($order);
            Toastr::success($order->order_code . ': ' . Steadfast::label($status), 'Courier');
        }
        return redirect()->back();
    }

    /** Refresh every order still on the way (100 per click). */
    public function syncAll()
    {
        $orders = Order::whereNotNull('consignment_id')
            ->where(function ($q) {
                $q->whereNull('courier_status')->orWhereNotIn('courier_status', Steadfast::FINAL_STATUSES);
            })->orderBy('courier_sent_at')->limit(100)->get();

        $updated = 0;
        foreach ($orders as $order) {
            if (Steadfast::refresh($order) !== null) {
                $this->applyCourierStatus($order);
                $updated++;
            }
        }

        Toastr::success($orders->count() . 'টির মধ্যে ' . $updated . 'টি অর্ডারের কুরিয়ার স্ট্যাটাস আপডেট হয়েছে।', 'Courier');
        return redirect()->back();
    }

    /** Courier delivered => order Successed; courier cancelled => order Return (stock back). */
    private function applyCourierStatus(Order $order)
    {
        if (in_array($order->courier_status, ['delivered', 'partial_delivered']) && $order->order_status !== 'Successed') {
            OrderStatus::change($order, 'Successed', false);
        } elseif ($order->courier_status === 'cancelled' && !in_array($order->order_status, Order::STOCK_RETURN_STATUSES)) {
            OrderStatus::change($order, 'Return', false);
        }
    }

    public function settings()
    {
        $title = 'Courier & Fraud Settings';
        $website = Website::first();
        $balance = Steadfast::configured() ? Steadfast::balance() : null;
        return view('admin.courier.settings', compact('title', 'website', 'balance'));
    }

    public function saveSettings(Request $request)
    {
        $this->validate($request, [
            'steadfast_api_key' => 'nullable|max:191',
            'steadfast_secret_key' => 'nullable|max:191',
            'fraud_phone_limit' => 'required|integer|min:0|max:100',
        ]);

        $website = Website::first();
        $website->steadfast_api_key = trim((string) $request->steadfast_api_key) ?: null;
        // keep the saved secret when the field is left empty
        if ($request->filled('steadfast_secret_key')) {
            $website->steadfast_secret_key = trim($request->steadfast_secret_key);
        }
        if ($request->remove_secret) {
            $website->steadfast_secret_key = null;
        }
        $website->fraud_phone_limit = (int) $request->fraud_phone_limit;
        $website->save();

        Toastr::success('Settings saved.', 'Success');
        return redirect()->back();
    }
}

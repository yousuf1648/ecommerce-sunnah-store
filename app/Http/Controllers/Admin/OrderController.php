<?php

namespace App\Http\Controllers\Admin;

use App\Order;
use App\OrderProduct;
use App\Services\FraudGuard;
use App\Services\OrderStatus;
use App\Services\Stock;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function cash_memo($order_id)
    {
        $title = 'Invoice';
        $order = Order::findOrFail($order_id);

        return view('admin.order.cash_memo', compact('title', 'order'));
    }

    /** Orders matching the list filters (status, date range, name/phone/order code). */
    private function filtered($status, $from, $to, $search)
    {
        $query = Order::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('phone', $search)
                  ->orWhere('phone', normalize_phone($search))
                  ->orWhere('order_code', $search)
                  ->orWhere('tracking_code', $search);
            });
        }
        if ($status) {
            $query->where('order_status', $status);
        }
        if ($from) {
            $query->where('created_at', '>=', Carbon::parse($from)->startOfDay());
        }
        if ($to) {
            $query->where('created_at', '<=', Carbon::parse($to)->endOfDay());
        }
        return $query;
    }

    private function listing($title, $status, Request $request = null)
    {
        $search = $request ? trim((string) $request->search) : null;
        $from = $request ? $request->from : null;
        $to = $request ? $request->to : null;
        $order_status = $status;

        $orders = $this->filtered($status, $from, $to, $search)->latest()->paginate(20)
            ->appends(compact('from', 'to', 'order_status', 'search'));

        $totals = $this->filtered($status, $from, $to, $search)
            ->selectRaw('COALESCE(SUM(total),0) as t, COALESCE(SUM(advance),0) as a')->first();
        $g_total = $totals->t;
        $g_advance = $totals->a;

        // order lines (with product) and phone histories for the whole page in a few queries
        $items = OrderProduct::with('Product')->whereIn('edit_code', $orders->pluck('edit_code'))->get()->groupBy('edit_code');
        $histories = FraudGuard::histories($orders->pluck('phone')->all());
        $blocked = \App\BlockedNumber::whereIn('phone', $orders->pluck('phone'))->pluck('phone')->all();

        return view('admin.order.all_order', compact(
            'title', 'orders', 'g_total', 'g_advance', 'search', 'order_status', 'from', 'to',
            'items', 'histories', 'blocked'
        ));
    }

    public function order_search(Request $request)
    {
        $status = in_array($request->order_status, OrderStatus::ALL) ? $request->order_status : null;
        return $this->listing('Order Search', $status, $request);
    }

    public function all_order()
    {
        return $this->listing('Order', null);
    }

    public function pending_order()
    {
        return $this->listing('Pending order', 'Pending');
    }

    public function confirmed_order()
    {
        return $this->listing('Confirmed order', 'Confirmed');
    }

    // the old "processing" menu shows Return orders
    public function processing_order()
    {
        return $this->listing('Return order', 'Return');
    }

    public function delivered_order()
    {
        return $this->listing('Delivered order', 'Delivered');
    }

    public function successed_order()
    {
        return $this->listing('Successed order', 'Successed');
    }

    public function refund_order()
    {
        return $this->listing('Refund order', 'Refund');
    }

    public function canceled_order()
    {
        return $this->listing('Canceled order', 'Canceled');
    }

    /** CSV of the filtered orders (opens in Excel with Bangla text). */
    public function order_export(Request $request)
    {
        $status = in_array($request->order_status, OrderStatus::ALL) ? $request->order_status : null;
        $query = $this->filtered($status, $request->from, $request->to, trim((string) $request->search))->latest();
        $filename = 'orders-' . now()->format('Y-m-d-His') . '.csv';

        return response()->stream(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Bangla
            fputcsv($out, ['Date', 'Order ID', 'Status', 'Name', 'Phone', 'Address', 'Products',
                'Subtotal', 'Shipping', 'Discount', 'Total', 'Advance', 'Due (COD)', 'Payment',
                'Source', 'Risk', 'Courier', 'Tracking', 'Courier status', 'Comments']);

            $query->chunk(200, function ($orders) use ($out) {
                $items = OrderProduct::whereIn('edit_code', $orders->pluck('edit_code'))->get()->groupBy('edit_code');
                foreach ($orders as $o) {
                    $lines = isset($items[$o->edit_code]) ? $items[$o->edit_code] : collect();
                    fputcsv($out, [
                        $o->created_at->format('Y-m-d H:i'), $o->order_code, $o->order_status,
                        $o->name, $o->phone, $o->address,
                        $lines->map(function ($i) {
                            return $i->title . ' x' . $i->quantity;
                        })->implode('; '),
                        $o->subtotal, $o->shipping_charge, $o->discount, $o->total, $o->advance, $o->due(),
                        $o->payment_method, $o->source, $o->risk_score, $o->courier, $o->tracking_code,
                        $o->courier_status, $o->comments,
                    ]);
                }
            });
            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function order_view($order_id)
    {
        $title = 'Order details';
        $order = Order::findOrFail($order_id);
        $history = FraudGuard::history($order->phone, $order->id);
        $isBlocked = \App\BlockedNumber::where('phone', $order->phone)->exists();

        // other open orders from the same phone can be merged into this one
        $mergeable = Order::where('phone', $order->phone)->where('id', '!=', $order->id)
            ->whereIn('order_status', ['Pending', 'Confirmed'])->whereNull('consignment_id')
            ->latest()->get();

        return view('admin.order.order_details', compact('title', 'order', 'history', 'isBlocked', 'mergeable'));
    }

    public function order_status_change(Request $request)
    {
        $this->validate($request, [
            'order_id' => 'required|integer',
            'order_status' => 'required|in:' . implode(',', OrderStatus::ALL),
        ]);

        $order = Order::findOrFail($request->order_id);
        OrderStatus::change($order, $request->order_status);

        Toastr::success('Order Successfully ' . $request->order_status . ' !', 'Success');

        // Return to the page the change was made from; Referer can be missing, so prefer the form's own URL.
        $to = (string) $request->input('redirect_to');
        if ($to !== '' && strpos($to, url('/')) === 0) {
            return redirect()->to($to);
        }
        return redirect()->back(302, [], route('admin.all_order'));
    }

    public function order_update(Request $request)
    {
        $this->validate($request, [
            'order_id' => 'required',
            'shipping_charge' => 'required|numeric|min:0',
            'advance' => 'nullable|numeric|min:0',
        ]);

        $order = Order::findOrFail($request->order_id);

        $total = $order->subtotal + $request->shipping_charge - $order->discount;

        $order->name = $request->name;
        $order->phone = normalize_phone($request->phone);
        $order->address = $request->address;
        $order->comments = $request->comments;

        $order->shipping_charge = $request->shipping_charge;
        $order->total = $total;
        $order->advance = (float) $request->advance;
        $order->advance_method = $request->advance_method;
        $order->ac_no = $request->ac_no;
        $order->adv_trans_id = $request->adv_trans_id;
        $order->save();

        Toastr::success('Order successfully update.', 'Success');
        return redirect()->back();
    }

    /** Delete an order and its lines; its stock goes back. */
    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            Stock::restore($order);
            OrderProduct::where('edit_code', $order->edit_code)->delete();
            $order->delete();
        });

        Toastr::success('Order ' . $order->order_code . ' deleted.', 'Success');
        return redirect()->route('admin.all_order');
    }

    /** Move another order's lines (same phone) into this order, then delete that order. */
    public function merge(Request $request, Order $order)
    {
        $this->validate($request, ['source_id' => 'required|integer']);
        $source = Order::findOrFail($request->source_id);

        if ($source->id == $order->id || $source->phone !== $order->phone) {
            Toastr::error('শুধু একই নম্বরের অন্য অর্ডার merge করা যায়।', 'Error');
            return redirect()->back();
        }
        if ($source->consignment_id || $order->consignment_id) {
            Toastr::error('কুরিয়ারে পাঠানো অর্ডার merge করা যায় না।', 'Error');
            return redirect()->back();
        }

        DB::transaction(function () use ($order, $source) {
            // take both out of stock bookkeeping, merge, then book the merged order again
            $targetWasDeducted = $order->stock_deducted;
            Stock::restore($source);
            Stock::restore($order);

            OrderProduct::where('edit_code', $source->edit_code)
                ->update(['edit_code' => $order->edit_code, 'order_code' => $order->order_code]);

            $order->subtotal = OrderProduct::where('edit_code', $order->edit_code)->sum('sub_total');
            $order->discount = $order->discount + $source->discount;
            $order->advance = $order->advance + $source->advance;
            $order->total = $order->subtotal + $order->shipping_charge - $order->discount;
            $note = 'Merged ' . $source->order_code;
            $order->comments = trim($order->comments ? $order->comments . ' | ' . $note : $note);
            $order->save();

            $source->delete();

            if ($targetWasDeducted || !in_array($order->order_status, Order::STOCK_RETURN_STATUSES)) {
                Stock::deduct($order);
            }
        });

        Toastr::success($source->order_code . ' merged into ' . $order->order_code . '.', 'Success');
        return redirect()->route('admin.order_view', $order->id);
    }
}

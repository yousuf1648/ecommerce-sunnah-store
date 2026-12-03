<?php

namespace App\Http\Controllers\Admin;

use App\Order;
use App\OrderProduct;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function cash_memo($order_id)
    {
        // for header
        $title = 'Invoice';
        $order = Order::find($order_id);

        return view('admin.order.cash_memo',compact('title','order'));
    }

    public function order_search(Request $request)
    {
        $search = $request->search;
        $order_status = $request->order_status;
        $from = $request->from;
        $to = $request->to;


        $query = Order::query();

        if (isset($search)) {
            $query = $query->where(function($query2) use ($search){
                $query2->where('name','LIKE','%'.$search.'%')
               ->orWhere('phone',$search)
               ->orWhere('order_code',$search);
          });
        }

        if (isset($order_status)) {
            $query = $query->where('order_status',$order_status);
        }

        if ($from && $to) {
            $query = $query->whereBetween('created_at',[$from,$to]);
        }

        $query = $query->latest()->paginate(20);
        $query->withPath('?from='.$from.'&to='.$to.'&order_status='.$order_status.'&search='.$search);
        $orders = $query;

        // for g.total
        $query = Order::query();

        if (isset($search)) {
            $query = $query->where(function($query2) use ($search){
                $query2->where('name','LIKE','%'.$search.'%')
               ->orWhere('phone',$search)
               ->orWhere('order_code',$search);
          });
        }

        if (isset($order_status)) {
            $query = $query->where('order_status',$order_status);
        }

        if ($from && $to) {
            $query = $query->whereBetween('created_at',[$from,$to]);
        }

        $g_total = $query->sum('total');
        $g_advance = $query->sum('advance');
        $g_aff_discount = $query->sum('aff_discount');


        $title = "Order Search";
        return view('admin.order.all_order',compact('title','orders','g_total','g_advance','search','order_status','from','to','g_aff_discount'));
    }

	// for all_order
    public function all_order()
    {
    	// for header
    	$title = 'Order';
    	$orders = Order::latest()->paginate(20);

        $g_total = Order::sum('total');
        $g_advance = Order::sum('advance');
        $g_aff_discount = Order::sum('aff_discount');

        $search = null;
        $order_status = null;
        $from = null;
        $to = null;

    	return view('admin.order.all_order',compact('title','orders','g_total','g_advance','search','order_status','from','to','g_aff_discount'));
    }

    // for pending_order
    public function pending_order()
    {
    	// for header
    	$title = 'Pending order';
        $orders = Order::where('order_status','Pending')->latest()->paginate(20);
        $g_total = Order::where('order_status','Pending')->sum('total');
    	$g_advance = Order::where('order_status','Pending')->sum('advance');
    	$g_aff_discount = Order::where('order_status','Pending')->sum('aff_discount');

        $search = null;
        $order_status = 'Pending';
        $from = null;
        $to = null;

    	return view('admin.order.all_order',compact('title','orders','g_total','g_advance','search','order_status','from','to','g_aff_discount'));
    }

    // for confirmed_order
    public function confirmed_order()
    {
    	// for header
    	$title = 'Confirmed order';
    	$orders = Order::where('order_status','Confirmed')->latest()->paginate(20);

        $g_total = Order::where('order_status','Confirmed')->sum('total');
        $g_advance = Order::where('order_status','Confirmed')->sum('advance');
        $g_aff_discount = Order::where('order_status','Confirmed')->sum('aff_discount');

        $search = null;
        $order_status = 'Confirmed';
        $from = null;
        $to = null;

    	return view('admin.order.all_order',compact('title','orders','g_total','g_advance','search','order_status','from','to','g_aff_discount'));
    }

    // for processing_order
    public function processing_order()
    {
    	// for header
    	$title = 'Return order';
    	$orders = Order::where('order_status','Return')->latest()->paginate(20);

        $g_total = Order::where('order_status','Return')->sum('total');
        $g_advance = Order::where('order_status','Return')->sum('advance');
        $g_aff_discount = Order::where('order_status','Return')->sum('aff_discount');

        $search = null;
        $order_status = 'Return';
        $from = null;
        $to = null;

    	return view('admin.order.all_order',compact('title','orders','g_total','g_advance','search','order_status','from','to','g_aff_discount'));
    }

    // for delivered_order
    public function delivered_order()
    {
    	// for header
    	$title = 'Delivered order';
    	$orders = Order::where('order_status','Delivered')->latest()->paginate(20);

        $g_total = Order::where('order_status','Delivered')->sum('total');
        $g_advance = Order::where('order_status','Delivered')->sum('advance');
        $g_aff_discount = Order::where('order_status','Delivered')->sum('aff_discount');

        $search = null;
        $order_status = 'Delivered';
        $from = null;
        $to = null;

    	return view('admin.order.all_order',compact('title','orders','g_total','g_advance','search','order_status','from','to','g_aff_discount'));
    }

    // for successed_order
    public function successed_order()
    {
    	// for header
    	$title = 'Successed order';
    	$orders = Order::where('order_status','Successed')->latest()->paginate(20);

        $g_total = Order::where('order_status','Successed')->sum('total');
        $g_advance = Order::where('order_status','Successed')->sum('advance');
        $g_aff_discount = Order::where('order_status','Successed')->sum('aff_discount');

        $search = null;
        $order_status = 'Successed';
        $from = null;
        $to = null;

    	return view('admin.order.all_order',compact('title','orders','g_total','g_advance','search','order_status','from','to','g_aff_discount'));
    }


    public function refund_order()
    {
    	// for header
    	$title = 'Refund order';
    	$orders = Order::where('order_status','Refund')->latest()->paginate(20);

        $g_total = Order::where('order_status','Refund')->sum('total');
        $g_advance = Order::where('order_status','Refund')->sum('advance');
        $g_aff_discount = Order::where('order_status','Refund')->sum('aff_discount');

        $search = null;
        $order_status = 'Refund';
        $from = null;
        $to = null;

    	return view('admin.order.all_order',compact('title','orders','g_total','g_advance','search','order_status','from','to','g_aff_discount'));
    }

    // for canceled_order
    public function canceled_order()
    {
    	// for header
    	$title = 'Canceled order';
    	$orders = Order::where('order_status','Canceled')->latest()->paginate(20);

        $g_total = Order::where('order_status','Canceled')->sum('total');
        $g_advance = Order::where('order_status','Canceled')->sum('advance');
        $g_aff_discount = Order::where('order_status','Canceled')->sum('aff_discount');

        $search = null;
        $order_status = 'Canceled';
        $from = null;
        $to = null;

    	return view('admin.order.all_order',compact('title','orders','g_total','g_advance','search','order_status','from','to','g_aff_discount'));
    }

    public function order_view($order_id)
    {
    	// for header
    	$title = 'Order details';
    	$order = Order::find($order_id);
    	return view('admin.order.order_details',compact('title','order'));
    }

    // for order_status_change
    public function order_status_change(Request $request)
    {
        $order = Order::find($request->order_id);

        if ($request->order_status=='Successed') {
            $order->status = "Paid";
        }
        $order->order_status = $request->order_status;
        $order->save();

        if ($request->order_status=='Confirmed') {
            $order_code = $order->order_code;
            $message = "প্রিয় গ্রাহক,\nঅভিনন্দন!\nআপনার অর্ডার নং ".$order_code." কনফার্ম করা হয়েছে এবং শীঘ্রই ডেলিভারী করা হবে।\n Altusbd.com";


            $number=$order->phone;

            // for sms send
            sms_send($number,$message);
        }

        if ($request->order_status=='Canceled') {
            $message = "প্রিয় গ্রাহক,\nআপনি Altusbd.com-এ একটি অর্ডার করেছেন কিন্তু এডভান্স না করায় অর্ডারটি বাতিল করা হয়েছে।\nঅনুগ্রহ করে পূণরায় অর্ডার করুন।";

            $number=$order->phone;

            // for sms send
            sms_send($number,$message);
        }

        if ($request->order_status=='Delivered') {
            $message = "প্রিয় গ্রাহক,\nআপনার অর্ডারটি সফলভাবে আমাদের কুরিয়ার এজেন্সী এর কাছে হস্তান্তর করা  হয়েছে।\n Altusbd.com-এ শপিং করার জন্য অনেক ধন্যবাদ!";

            $number=$order->phone;

            // for sms send
            sms_send($number,$message);
        }

        if ($request->order_status=='Refund') {
            $order_code = $order->order_code;
            $message = "প্রিয় গ্রাহক,\nআপনার অর্ডার নং ".$order_code." স্টক শেষ হয়ে যাওয়ায় রিফান্ড করা হয়েছে!\n Altusbd.com";


            $number=$order->phone;

            // for sms send
            sms_send($number,$message);
        }

        Toastr::success('Order Successfully '.$request->order_status.' !','Success');
        return redirect()->back();
    }

    public function order_update(Request $request)
    {
        $this->validate($request,[
            'order_id' => 'required',

        ]);

        $order = Order::find($request->order_id);

        $total = $order->subtotal + $request->shipping_charge - $order->discount;

        $order->name = $request->name;
        $order->phone = $request->phone;
        $order->address = $request->address;
        $order->comments = $request->comments;

        $order->shipping_charge = $request->shipping_charge;
        $order->total = $total;
        $order->advance = $request->advance;
        $order->advance_method = $request->advance_method;
        $order->ac_no = $request->ac_no;
        $order->adv_trans_id = $request->adv_trans_id;
        $order->save();

        Toastr::success('Order successfully update.' ,'Success');
        return redirect()->back();
    }

}

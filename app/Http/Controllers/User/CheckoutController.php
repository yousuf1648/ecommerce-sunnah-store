<?php

namespace App\Http\Controllers\user;

use App\Order;
use Auth;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class CheckoutController extends Controller
{
    // for my_order
    public function my_order()
    {
        // for header
        $title = 'Order list';
        $orders = Order::where('user_id',Auth::id())->latest()->paginate(10);

        return view('user.order',compact('title','orders'));
    }

    // for order_cancel
    public function order_cancel($order_id)
    {
        $order = Order::find($order_id);
        $order->order_status = 'Canceled';
        $order->save();

        Toastr::success('Order Successfully Cancled !','Success');
        return redirect()->back();
    }

    // for order_cancel
    public function order_success($order_id)
    {
        $order = Order::find($order_id);
        $order->status = "Paid";
        $order->order_status = 'Successed';
        $order->save();

        Toastr::success('Order Successfully Done !','Success');
        return redirect()->back();
    }

    // for order_view
    public function order_view($order_id)
    {
        $order = Order::find($order_id);
        if ($order->user_id == Auth::id()) {
           // for header
           $title = 'Order details';
           return view('user.order_view',compact('title' ,'order' ));
        } else {
            return redirect()->back();
        }
        
    }

}

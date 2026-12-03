<?php

namespace App\Http\Controllers\Affiliate;

use App\Coupon;
use App\Order;
use Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AffiliateController extends Controller
{   
    public function affiliate_order()
    {
        $title = "Referral History";
        $coupons = Coupon::where('user_id',Auth::id())->select('coupon_code')->get();
        $orders = Order::whereIn('coupon',$coupons)->where('order_status','!=','Pending')->where('aff_discount','>',0)->orderBy('id','desc')->paginate(50);

        $search = null;
        $order_status = null;
        $from = null;
        $to = null;

    	return view('affiliate.affiliate.order',compact('title','orders','search','order_status','from','to'));
    }

    public function affiliate_order_search(Request $request)
    {
        $search = $request->search;
        $order_status = $request->order_status;
        $from = $request->from;
        $to = $request->to;

        $coupons = Coupon::where('user_id',Auth::id())->select('coupon_code')->get();
        $query = Order::query();
        $query = $query->whereIn('coupon',$coupons);
        
        if (isset($search)) {
            $query = $query->where('order_code','LIKE','%'.$search.'%');
        }

        if (isset($order_status)) {
            $query = $query->where('order_status',$order_status);
        }else {
            $query = $query->where('order_status','!=','Pending');
        }

        if ($from && $to) {
            $query = $query->whereBetween('created_at',[$from,$to]);
        }
        
        $query = $query->where('aff_discount','>',0)->orderBy('id','desc')->paginate(50);
        $query->withPath('?from='.$from.'&to='.$to.'&order_status='.$order_status.'&search='.$search);
        $orders = $query;

        $title = "Referral History";
        return view('affiliate.affiliate.order',compact('title','orders','search','order_status','from','to'));
    }
}

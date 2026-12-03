<?php

namespace App\Http\Controllers\Admin;

use App\User;
use App\Order;
use App\Coupon;
use App\Payment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AffiliateController extends Controller
{
    public function affiliate_member()
    {
        $title = "Affiliate Members";
        $users = User::where('role_id',4)->orderBy('id','asc')->paginate(30);
        $search = null;
        return view('admin.affiliate.member',compact('title','users','search'));
    }

    public function affiliate_member_search(Request $request)
    {
        $search = $request->search;

        $query = User::query();
        if (isset($search)) {
            $query = $query->where('name','LIKE','%'.$search.'%');
            $query = $query->orWhere('phone',$search);
            $query = $query->orWhere('email', 'LIKE', '%'.$search.'%');
        }

        $query = $query->where('role_id',4)->orderBy('id','asc')->paginate(30);
        $query->withPath('?search='.$search);

        $users = $query;
        $title = "Affiliate Members";
        return view('admin.affiliate.member',compact('title','users','search'));
    }

    public function affiliate_member_details($user_id)
    {
        $user = User::find($user_id);
        $coupon_code = Coupon::where('user_id',$user->id)->select('coupon_code')->get();
        $orders = Order::whereIn('coupon',$coupon_code)->where('order_status','!=','Pending')->where('aff_discount','>',0)->orderBy('id','desc')->paginate(30);
        $payments = Payment::where('user_id',$user->id)->orderBy('id','desc')->paginate(30);
        $coupons = Coupon::where('user_id',$user->id)->get();
        $title = $user->name." / ".$user->phone;
    	return view('admin.affiliate.member_details',compact('orders','coupons','payments','user','title'));
    }
    
    public function affiliate_order()
    {
        $title = "Affiliate Orders";
        $orders = Order::where('order_status','!=','Pending')->where('aff_discount','>',0)->orderBy('id','desc')->paginate(50);

        $g_total = Order::where('order_status','!=','Pending')->where('aff_discount','>',0)->sum('total');
        $g_aff_discount = Order::where('order_status','!=','Pending')->where('aff_discount','>',0)->sum('aff_discount');

        $search = null;
        $order_status = null;
        $from = null;
        $to = null;

    	return view('admin.affiliate.order',compact('title','orders','g_total','search','order_status','from','to','g_aff_discount'));
    }

    public function affiliate_order_search(Request $request)
    {
        $search = $request->search;
        $order_status = $request->order_status;
        $from = $request->from;
        $to = $request->to;

        
        $query = Order::query();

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

        // for g.total
        $query = Order::query();
        $query = $query->where('aff_discount','>',0);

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
        
        $g_total = $query->sum('total');
        $g_aff_discount = $query->sum('aff_discount');

        $title = "Affiliate Orders";
        return view('admin.affiliate.order',compact('title','orders','g_total','search','order_status','from','to','g_aff_discount'));
    }
}

<?php

namespace App\Http\Controllers\Affiliate;

use App\Coupon;
use App\Order;
use App\Payment;
use Auth;
use Illuminate\Support\Facades\Hash;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $coupon_code = Coupon::where('user_id',Auth::id())->select('coupon_code')->get();
        $orders = Order::whereIn('coupon',$coupon_code)->where('order_status','!=','Pending')->where('aff_discount','>',0)->orderBy('id','desc')->paginate(30);
        $payments = Payment::where('user_id',Auth::id())->orderBy('id','desc')->paginate(30);
        $coupons = Coupon::where('user_id',Auth::id())->get();
    	return view('affiliate.dashboard',compact('orders','coupons','payments'));
    }

    public function settings()
    {
        return view('affiliate.settings');
    }

    public function updatePassword(Request $request)
    {
        $this->validate($request,[
            'old_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $hashedPassword = Auth::user()->password;
        if (Hash::check($request->old_password,$hashedPassword))
        {
            if (!Hash::check($request->password,$hashedPassword))
            {
                $user = User::find(Auth::id());
                $user->password = Hash::make($request->password);
                $user->save();
                Toastr::success('Password has changed successfully','Success');
                Auth::logout();
                return redirect()->back();
            } else {
                Toastr::error('New password cannot be the same as old password.','Error');
                return redirect()->back();
            }
        } else {
            Toastr::error('Current password not match.','Error');
            return redirect()->back();
        }

    }
}

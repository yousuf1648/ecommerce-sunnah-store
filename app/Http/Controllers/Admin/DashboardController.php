<?php

namespace App\Http\Controllers\Admin;

use App\Product;
use App\Order;
use App\Contact_us;
use App\User;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function dashboard()
    {
        
        $product = Product::latest()->count();
        $order_pending =Order::where('order_status','Pending')->count();
        $order_Confirmed =Order::where('order_status','Confirmed')->count();
        $order_Processing =Order::where('order_status','Processing')->count();
        $order_Delivered =Order::where('order_status','Delivered')->count();
        $order_Successed =Order::where('order_status','Successed')->count();
        $order_Canceled =Order::where('order_status','Canceled')->count();
        $allorder =Order::count();

        $messeges = Contact_us::count();
        $users = User::where('role_id','!=',1)->count();

        return view('admin.dashboard',compact('product','order_pending','order_Confirmed','order_Processing','order_Delivered','order_Successed','order_Canceled','allorder','messeges','users'));
    	
    }

    public function member()
    {
        $title = "Members";
        $users = User::where('role_id',2)->latest()->paginate(15);
        $search = null;
        return view('admin.member',compact('title','users','search'));
    }

    public function member_search(Request $request)
    {
        $search = $request->search;

        $query = User::query();
        if (isset($search)) {
            $query = $query->where('name','LIKE','%'.$search.'%');
            $query = $query->orWhere('phone', 'LIKE', '%'.$search.'%');
            $query = $query->orWhere('email', 'LIKE', '%'.$search.'%');
        }

        $query = $query->where('role_id',2)->latest()->paginate(15);
        $query->withPath('?search='.$search);

        $users = $query;
        $title = "Members";
        return view('admin.member',compact('title','users','search'));
    }

    public function settings()
    {
        return view('admin.settings');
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
                Toastr::success('Password Successfully Changed','Success');
                Auth::logout();
                
                Auth::logoutOtherDevices($request->old_password);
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

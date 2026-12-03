<?php

namespace App\Http\Controllers\Admin;

use App\Coupon;
use App\Product;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $coupons = Coupon::latest()->paginate(50);
        $title = "Coupon";
        return view('admin.coupon.index',compact('coupons','title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $products = Product::latest()->where('status','Active')->get();
        $title = "Create a new coupon";
        $users = User::where('role_id',4)->orderBy('name','asc')->get();
        return view('admin.coupon.create',compact('products','title','users'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'coupon_code' => 'required|unique:coupons',
            'product_id' => 'required',
            'discount' => 'required',
            'type' => 'required',
            'status' => 'required',
        ]);

        $coupon = new Coupon();
        $coupon->coupon_code = $request->coupon_code;
        $coupon->product_id = $request->product_id;
        $coupon->discount = $request->discount;
        $coupon->type = $request->type;
        $coupon->user_id = $request->user_id;
        $coupon->affiliate_discount = $request->affiliate_discount;
        $coupon->aff_dis_type = $request->aff_dis_type;
        $coupon->status = $request->status;
        $coupon->save();

        Toastr::success('Coupon successfully saved' ,'Success');
        return redirect()->back();
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */
    public function edit(Coupon $coupon)
    {
        $products = Product::latest()->where('status','Active')->get();
        $title = "Update coupon";
        $users = User::where('role_id',4)->orderBy('name','asc')->get();
        return view('admin.coupon.edit',compact('products','title','coupon','users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Coupon $coupon)
    {
        $this->validate($request,[
            'coupon_code' => 'required',
            'product_id' => 'required',
            'discount' => 'required',
            'status' => 'required',
            'type' => 'required',
        ]);

        $coupon->coupon_code = $request->coupon_code;
        $coupon->product_id = $request->product_id;
        $coupon->discount = $request->discount;
        $coupon->type = $request->type;
        $coupon->user_id = $request->user_id;
        $coupon->affiliate_discount = $request->affiliate_discount;
        $coupon->aff_dis_type = $request->aff_dis_type;
        $coupon->status = $request->status;
        $coupon->save();

        Toastr::success('Coupon successfully update' ,'Success');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */
    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        Toastr::success('Coupon successfully deleted' ,'Success');
        return redirect()->back();
    }
}

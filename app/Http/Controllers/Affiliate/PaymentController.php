<?php

namespace App\Http\Controllers\Affiliate;

use App\Payment;
use Auth;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = "Payments History";
        $payments = Payment::where('user_id',Auth::id())->orderBy('id','desc')->paginate(20);

        return view('affiliate.affiliate.payment',compact('title','payments'));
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
            'amount' => 'required|numeric',
            'method' => 'required',
            'account_number' => 'required',
            'password' => 'required',
        ]);

        if (Hash::check($request->password,Auth::user()->password)) {

            if ($request->amount > affi_balance(Auth::id()) or $request->amount==0 ) {
                Toastr::error('Insufficient Balance!' ,'Error');
                return redirect()->back();
            }

            $payment = new Payment();
            $payment->user_id = Auth::id();
            $payment->amount = $request->amount;
            $payment->method = $request->method;
            if ($request->method == 'Bank Transfer') {
                $payment->bank_name = $request->bank_name;
                $payment->branch = $request->branch;
                $payment->account_name = $request->account_name;
            }
            
            $payment->account_number = $request->account_number;
            $payment->save();

            Toastr::success('Payment request has send successfully. Please wait!' ,'Success');
            return redirect()->back();
            
        } else {
            Toastr::error('Incorrect Password!' ,'Error');
            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function edit(Payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Payment $payment)
    {
        //
    }
}

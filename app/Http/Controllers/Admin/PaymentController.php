<?php

namespace App\Http\Controllers\Admin;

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
        $orderby = 'asc';
        $status = 'Pending';
        $from = null;
        $to = null;

        $payments = Payment::where('status',$status)->orderBy('id',$orderby)->paginate(20);
        $t_amount = Payment::where('status',$status)->sum('amount');

        return view('admin.affiliate.payment',compact('title','payments','t_amount','orderby','status','from','to'));
    }

    public function payment_search(Request $request)
    {
        $orderby = $request->orderby;
        $status = $request->status;
        $from = $request->from;
        $to = $request->to;
        
        $query = Payment::query();
        if (isset($status)) {
            $query = $query->where('status',$status);
        }

        if ($from && $to) {
            $query = $query->whereBetween('created_at',[$from,$to]);
        }
        
        $query = $query->orderBy('id',$orderby)->paginate(20);
        $query->withPath('?from='.$from.'&to='.$to.'&status='.$status.'&orderby='.$orderby);
        $payments = $query;

        // for g.total
        $query = Payment::query();
        if (isset($status)) {
            $query = $query->where('status',$status);
        }

        if ($from && $to) {
            $query = $query->whereBetween('created_at',[$from,$to]);
        }
        
        $query = $query->sum('amount');
        $t_amount = $query;

        $title = "Payments History";
        return view('admin.affiliate.payment',compact('title','payments','t_amount','orderby','status','from','to'));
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
        $this->validate($request,[
            'comment' => 'required',
            'status' => 'required',
            'password' => 'required',
        ]);

        if (Hash::check($request->password,Auth::user()->password)) {

            $payment->comment = $request->comment;
            $payment->status = $request->status;
            $payment->employee_id = Auth::id();
            $payment->save();

            Toastr::success('Action has done successfully.' ,'Success');
            return redirect()->back();
            
        } else {
            Toastr::error('Incorrect Password!' ,'Error');
            return redirect()->back();
        }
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

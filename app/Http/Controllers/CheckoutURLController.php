<?php

namespace App\Http\Controllers;

use App\OrderProduct;
use App\Order;
use App\Coupon;
use Auth;
use App\Http\Controllers\Controller;
use App\Util\BkashCredential;
use Illuminate\Http\Request;
use Session;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\FraudGuard;
use App\Services\Stock;

class CheckoutURLController extends Controller
{
    private $base_url;

    public function __construct()
    {
        // $this->base_url = 'https://tokenized.sandbox.bka.sh/v1.2.0-beta';
        $this->base_url = 'https://tokenized.pay.bka.sh/v1.2.0-beta';
    }

    public function authHeaders(){
        return array(
            'Content-Type:application/json',
            'Authorization:' .$this->grant(),
            'X-APP-Key:'.env('BKASH_CHECKOUT_URL_APP_KEY')
        );
    }
         
    public function curlWithBody($url,$header,$method,$body_data_json){
        $curl = curl_init($this->base_url.$url);
        curl_setopt($curl,CURLOPT_HTTPHEADER, $header);
        curl_setopt($curl,CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl,CURLOPT_POSTFIELDS, $body_data_json);
        curl_setopt($curl,CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($curl, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }

    public function storeLog($url,$header,$body_data,$response){
        $log_data=["url"=>$this->base_url.$url,"header"=>$header,"body"=> $body_data,"api response"=>json_decode($response)];
        return Log::channel('bkash')->info($log_data);
    }

    public function grant()
    {
        $header = array(
                'Content-Type:application/json',
                'username:'.env('BKASH_CHECKOUT_URL_USER_NAME'),
                'password:'.env('BKASH_CHECKOUT_URL_PASSWORD')
                );
        $header_data_json=json_encode($header);

        $body_data = array('app_key'=> env('BKASH_CHECKOUT_URL_APP_KEY'), 'app_secret'=>env('BKASH_CHECKOUT_URL_APP_SECRET'));
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/token/grant',$header,'POST',$body_data_json);

        $token = json_decode($response)->id_token;
        
        //$this->storeLog('/tokenized/checkout/token/grant',$header,$body_data,$response);

        return $token;
    }


    public function checkout()
    {
        $carts = session()->get('cart');
        if ($carts) {
            $title = 'Checkout';
            $inside = shipping_charge()[0];
            $beside = shipping_charge()[1];
            $outside = shipping_charge()[2];
            $advance = shipping_charge()[3];
            return view('checkout',compact('title','carts','inside','beside','outside','advance'));
        } else {
            Toastr::error('Please select a product first.','Error');
            return redirect()->back();
        }
    }

    public function checkout_sdifei56(Request $request)
    {
        // return $request;
        $this->validate($request,[
            'payment_method' => 'required|in:Cash,Online',
            'shipping' => 'required|in:inside,beside,outside',
            'name' => 'required|max:100',
            'phone' => ['required', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'address' => 'required|max:500',
            'adv_trans_id' => 'nullable|unique:orders',
        ], [
            'phone.regex' => 'সঠিক মোবাইল নম্বর দিন (যেমন 01XXXXXXXXX)।',
        ]);
        $phone = normalize_phone($request->phone);

        // drop cart lines whose product/variant no longer exists
        $cart = array_filter((array) session('cart'), function ($details, $code) {
            return variant($code) !== null;
        }, ARRAY_FILTER_USE_BOTH);
        session()->put('cart', $cart);

        if (!$cart) {
            Toastr::error('Please select a product first.','Error');
            return redirect()->route('home');
        }

        // an advance is due for online payment, or when a product needs one on cash on delivery
        if ($request->payment_method == 'Online' || shipping_charge()[3] > 0) {
            $this->validate($request, [
                'advance_method' => 'required|in:'.implode(',', array_keys(payment_accounts())),
                'ac_no' => 'required',
                'adv_trans_id' => 'required|unique:orders',
            ], [
                'advance_method.required' => 'কোন মাধ্যমে টাকা পাঠিয়েছেন সেটি সিলেক্ট করুন।',
                'advance_method.in' => 'সঠিক পেমেন্ট মাধ্যম সিলেক্ট করুন।',
                'ac_no.required' => 'যে নম্বর থেকে টাকা পাঠিয়েছেন সেটি লিখুন।',
                'adv_trans_id.required' => 'Transaction ID লিখুন।',
                'adv_trans_id.unique' => 'এই Transaction ID দিয়ে আগেই অর্ডার করা হয়েছে।',
            ]);
        }

        // stock and fake-order checks before anything is saved
        $wanted = [];
        foreach ($cart as $code => $details) {
            $pid = variant($code)->product_id;
            $wanted[$pid] = (isset($wanted[$pid]) ? $wanted[$pid] : 0) + (int) $details['quantity'];
        }
        if ($error = Stock::shortage($wanted)) {
            Toastr::error($error, 'Error');
            return redirect()->back()->withInput();
        }

        $fraud = FraudGuard::check($request, $phone, $request->name, $request->address, (bool) $request->adv_trans_id);
        if ($fraud['blocked']) {
            Toastr::error($fraud['message'], 'Error');
            return redirect()->back()->withInput();
        }

        $transaction_code = website()->b_code.uniqid();
        $last_ac = Order::select('id')->orderBy('id','desc')->first();

        if (isset($last_ac)) {
            $order_code = website()->b_code.sprintf('%04d',$last_ac->id+1);
        }else {
            $order_code = website()->b_code.sprintf('%04d',1);
        }

        if (session('cart')) {
            $edit_code = uniqid();
            $t_subtotal = 0;
            $advance = shipping_charge()[3];
            $discount = 0;

            $coupon = Coupon::where('coupon_code',$request->coupon)->where('status','Active')->first();
            if (isset($coupon)) {
                $discount = coupon_discount($request->coupon);
            }

            $shipping_charge = 0;

            if ($request->shipping=='inside') {
                $shipping_charge = shipping_charge()[0];
            }

            if ($request->shipping=='beside') {
                $shipping_charge = shipping_charge()[1];
            }

            if ($request->shipping=='outside') {
                $shipping_charge = shipping_charge()[2];
            }

            foreach (session('cart') as $code => $details) {
                $sub_total = variant($code)->sale_price * $details['quantity'];
                $t_subtotal += $sub_total;

                $orderProduct = new OrderProduct();
                $orderProduct->order_code = $order_code;
                $orderProduct->edit_code = $edit_code;
                $orderProduct->product_id = variant($code)->product_id;
                $orderProduct->title = variant($code)->title;
                $orderProduct->variant = variant($code)->variant;
                $orderProduct->sell_price = variant($code)->sale_price;
                $orderProduct->quantity = $details['quantity'];
                $orderProduct->sub_total = $sub_total;
                $orderProduct->save();

            }

            $discount = min($discount, $t_subtotal);
            $total = $t_subtotal + $shipping_charge - $discount;

            // ----------order-----------
            $order = new Order();
            if (Auth::check() && Auth::user()->role_id == 2) {
                $order->user_id = Auth::id();
            }
            $order->order_code = $order_code;
            $order->edit_code = $edit_code;
            $order->subtotal = $t_subtotal;
            $order->shipping_charge = $shipping_charge;
            if (isset($coupon)) {
                $order->coupon = $coupon->coupon_code;
            }
            $order->discount = $discount;
            $order->total = $total;

            if ($request->payment_method=='Online') {
                $order->advance = $total;
                $advance = $total;
            }else {
                $order->advance = $advance;
                $advance = $advance;
            }
            $order->advance_method = $request->advance_method;
            if ($request->advance_method != 'aBkash') {
                $order->ac_no = $request->ac_no;
                $order->adv_trans_id = $request->adv_trans_id;
            }
            $order->payment_method = $request->payment_method;
            $order->name = $request->name;
            $order->phone = $phone;
            $order->address = $request->address;
            $order->comments = $request->comments;
            $order->transaction_id = $transaction_code;
            $order->source = 'website';
            FraudGuard::stamp($order, $request, $fraud);
            $order->save();

            Stock::deduct($order);

        }


        session()->forget('cart');

        if ($request->advance_method != 'aBkash' || $advance <1) {
            return redirect('/success?code='.$transaction_code);
        } else {
            $header =$this->authHeaders();

            $body_data = array(
                'mode' => '0011',
                'payerReference' => ' ',
                'callbackURL' => 'https://cellbun.com/bkash/checkout-url/callback',
                'amount' => $advance,
                'currency' => 'BDT',
                'intent' => 'sale',
                'merchantInvoiceNumber' => $order_code
            );
            $body_data_json=json_encode($body_data);

            $response = $this->curlWithBody('/tokenized/checkout/create',$header,'POST',$body_data_json);
            
            Session::forget('paymentID');
            Session::put('paymentID', json_decode($response)->paymentID);

            $this->storeLog('/tokenized/checkout/create',$header,$body_data,$response);

            return redirect((json_decode($response)->bkashURL));
        }
    }

    public function success(Request $request)
    {
        $code = $request->code;
        $order = Order::where('transaction_id',$code)->orderBy('id','desc')->first();
        
        if (isset($order)) {
            $title = 'Success';
            return view('success',compact('title','order'));
        } else {
            return redirect()->route('home');
        }
    }

    public function execute($paymentID)
    {

        $header =$this->authHeaders();
        $body_data = array(
            'paymentID' => $paymentID
        );
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/execute',$header,'POST',$body_data_json);

        $this->storeLog('/tokenized/checkout/execute',$header,$body_data,$response);
        // your database operation
        return $response;
    }

    public function queryURL($paymentID)
    {

        $header =$this->authHeaders();

        $body_data = array(
            'paymentID' => $paymentID,
        );
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/payment/status',$header,'POST',$body_data_json);
       
        //$this->storeLog('/tokenized/checkout/payment/status',$header,$body_data,$response);

         return $response;
    }

    public function callback(Request $request)
    {
        $allRequest = $request->all();
        if(isset($allRequest['status']) && $allRequest['status'] == 'failure'){
            return view('CheckoutURL.fail')->with([
                'statusMessage' => 'Payment Failure'
            ]);

        }else if(isset($allRequest['status']) && $allRequest['status'] == 'cancel'){
            return view('CheckoutURL.fail')->with([
                'statusMessage' => 'Payment Cancell'
            ]);

        }else{
            
            $response = $this->execute($allRequest['paymentID']);

            $arr = json_decode($response,true);
    
            if(array_key_exists("statusCode",$arr) && $arr['statusCode'] != '0000'){
                return view('CheckoutURL.fail')->with([
                    'statusMessage' => $arr['statusMessage'],
                ]);
            }else if(array_key_exists("message",$arr)){
                // if execute api failed to response
                sleep(1);
                $query = $this->queryURL($allRequest['paymentID']);
                $arr = json_decode($query,true);
                
                $order_code = $arr['merchantInvoiceNumber'];

                $order = Order::where('order_code',$order_code)->first();
                $order->ac_no = $arr['customerMsisdn'];
                $order->adv_trans_id = $arr['trxID'];
                $order->paymentID = $arr['paymentID'];
                $order->status = "Paid";
                $order->order_status = 'Confirmed';
                $order->save();

                // ------for sms--------
                $order_code = $order->order_code;
                $message = "প্রিয় গ্রাহক,\nঅভিনন্দন!\nআপনার অর্ডার নং ".$order_code." কনফার্ম করা হয়েছে এবং শীঘ্রই ডেলিভারী করা হবে।\n ".sms_title();

                $number=$order->phone;

                // for sms send
                sms_send($number,$message);

                $transaction_code = $order->transaction_id;
                return redirect('/success?code='.$transaction_code);

            }

            $order_code = $arr['merchantInvoiceNumber'];

            $order = Order::where('order_code',$order_code)->first();
            $order->ac_no = $arr['customerMsisdn'];
            $order->adv_trans_id = $arr['trxID'];
            $order->paymentID = $arr['paymentID'];
            $order->status = "Paid";
            $order->order_status = 'Confirmed';
            $order->save();

            // ------for sms--------
            $order_code = $order->order_code;
            $message = "প্রিয় গ্রাহক,\nঅভিনন্দন!\nআপনার অর্ডার নং ".$order_code." কনফার্ম করা হয়েছে এবং শীঘ্রই ডেলিভারী করা হবে।\n ".sms_title();

            $number=$order->phone;

            // for sms send
            sms_send($number,$message);

            $transaction_code = $order->transaction_id;
            return redirect('/success?code='.$transaction_code);

        }

    }
 

    public function query(Request $request){
        return view('CheckoutURL.query-payment');
    }

    public function queryPayment(Request $request){
        $paymentID = $request->paymentID;

        Session::forget('bkash_token');
        $token = $this->grant();
        Session::put('bkash_token', $token);

        $header =$this->authHeaders();

        $body_data = array(
            'paymentID' => $paymentID,
        );
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/payment/status',$header,'POST',$body_data_json);
       
        //$this->storeLog('/tokenized/checkout/payment/status',$header,$body_data,$response);

         return view('CheckoutURL.query-payment')->with([
            'response' => $response,
        ]);
    }

    public function search(Request $request){
        return view('CheckoutURL.search-transaction');
    }

    public function searchTransaction(Request $request){
        $trxID = $request->trxID;

        Session::forget('bkash_token');
        $token = $this->grant();
        Session::put('bkash_token', $token);

        $header =$this->authHeaders();

        $body_data = array(
            'trxID' => $trxID,
        );
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/general/searchTran',$header,'POST',$body_data_json);
            
        //$this->storeLog('/tokenized/checkout/general/searchTran',$header,$body_data,$response);

        return view('CheckoutURL.search-transaction')->with([
            'response' => $response,
        ]);
    }

    public function getRefund(Request $request)
    {
        return view('CheckoutURL.refund');
    }

    public function refund(Request $request)
    {
        Session::forget('bkash_token');
        $token = $this->grant();
        Session::put('bkash_token', $token);

        $header =$this->authHeaders();

        $body_data = array(
            'paymentID' => $request->paymentID,
            'amount' => $request->amount,
            'trxID' => $request->trxID,
            'sku' => 'sku',
            'reason' => 'Quality issue'
        );
     
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/payment/refund',$header,'POST',$body_data_json);

        
        //$this->storeLog('/tokenized/checkout/payment/refund',$header,$body_data,$response);
        
        // your database operation
        return view('CheckoutURL.refund')->with([
            'response' => $response,
        ]);
    }

    
    public function getRefundStatus(Request $request)
    {
        return view('CheckoutURL.refund-status');
    }

    public function refundStatus(Request $request)
    {     
        Session::forget('bkash_token');  
        $token = $this->grant();
        Session::put('bkash_token', $token);

        $header =$this->authHeaders();

        $body_data = array(
            'paymentID' => $request->paymentID,
            'trxID' => $request->trxID,
        );
        $body_data_json = json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/payment/refund',$header,'POST',$body_data_json);
                
       // $this->storeLog('/tokenized/checkout/payment/refund-status',$header,$body_data,$response);
        
        return view('CheckoutURL.refund-status')->with([
            'response' => $response,
        ]);
    }
    
}

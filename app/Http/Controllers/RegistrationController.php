<?php

namespace App\Http\Controllers;

use App\User;
use Auth;
use Illuminate\Support\Facades\Hash;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function affiliate()
    {
        $title = 'Cell Bun Affiliates Signup';
        return view('auth.affiliate',compact('title'));
    }

    public function forgot_password()
    {
        return view('auth.forgot_password');
    }

    public function forgot_password_post(Request $request)
    {
        $this->validate($request,[
            'phone' => 'required|max:20|exists:users,phone',
        ]);

        $otp = str_random(8);

        $user =  User::where('phone',$request->phone)->first();
        $user->password = Hash::make($otp);
        $user->save();

        $message = "Your Altusbd.com new password is ".$otp." After login please change it thanks.";

        $number=$request->phone;

        // for sms send
        sms_send($number,$message);

        Toastr::success('Password reset successfully please login.','Success');
        return redirect()->route('login');
    }

    public function verify(Request $request)
    {
    	$this->validate($request,[
    	    'rcode' => 'required',
    	    'name' => 'required|string|max:100',
    	    'phone' => 'required|max:20|unique:users',
            'email' => 'nullable|string|email|max:100|unique:users',
            'address' => 'required|string|max:2000',
    	    'password' => 'required|string|min:6|confirmed',
    	]);

    	$otp = rand ( 10000 , 99999 );

    	session()->put('rcode', $request->rcode);
    	session()->put('name', $request->name);
        session()->put('phone', $request->phone);
        session()->put('email', $request->email);
    	session()->put('address', $request->address);
    	session()->put('password', $request->password);
    	session()->put('otp', $otp);

    	$message = "Your Altusbd.com OTP code is ".$otp;

    	$number=$request->phone;

    	// for sms send
        sms_send($number,$message);

    	return redirect()->route('confirm');
    }

    public function confirm()
    {
    	if (session()->has('phone')) {
    		return view('auth.confirm');
    	} else {
    		return redirect()->route('register');
    	}


    }

    public function resend()
    {
    	if (session()->has('phone')) {
    		$otp = rand ( 10000 , 99999 );

    		session()->put('otp', $otp);

    		$message = "Your Altusbd.com OTP code is ".$otp;

    		$number=session()->get('phone');

    		// for sms send
            sms_send($number,$message);

    		return redirect()->back()->with('success',"Verification code resend successfully.");
    	} else {
    		return redirect()->route('register');
    	}


    }

    public function confirm_post(Request $request)
    {
    	if (session()->get('otp')!=$request->code) {
    		return redirect()->back()->with('error',"Sorry, verification code doesn't match.");
    	}

    	$user = new User();
        if (session()->get('rcode') == 'afm') {
            $user->role_id = 4;
        }
        $user->name = session()->get('name');
        $user->email = session()->get('email');
        $user->password = Hash::make(session()->get('password'));
        $user->phone = session()->get('phone');
        $user->address = session()->get('address');
    	$user->save();

    	// -------forget---------
    	session()->forget('rcode');
    	session()->forget('name');
    	session()->forget('phone');
    	session()->forget('email');
        session()->forget('address');
        session()->forget('password');
    	session()->forget('otp');

    	Auth::login($user, true);

    	Toastr::success('Register successfully done.','Success');
    	return redirect()->route('user.dashboard');
    }

}

<?php

namespace App\Http\Controllers;

use App\User;
use Auth;
use Illuminate\Cache\RateLimiter;
use Illuminate\Support\Facades\Hash;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // OTP rules
    const OTP_TTL = 300;            // a code is valid for 5 minutes
    const OTP_MAX_ATTEMPTS = 5;     // wrong tries allowed per code
    const OTP_RESEND_AFTER = 60;    // seconds before the same number can get a new code

    // abuse limits (counted in the cache, so they survive a new session)
    const SMS_PER_PHONE = 3;        // codes per number per window
    const SMS_PER_IP = 6;           // codes per IP per window
    const VERIFY_PER_IP = 20;       // code checks per IP per window
    const LIMIT_WINDOW = 900;       // 15 minutes

    const PHONE_RULE = 'regex:/^01[3-9][0-9]{8}$/';

    // ---------------- forgot password ----------------

    public function forgot_password()
    {
        return view('auth.forgot_password');
    }

    public function forgot_password_post(Request $request)
    {
        $request->merge(['phone' => normalize_phone($request->phone)]);
        $this->validate($request, [
            'phone' => ['required', 'max:20', self::PHONE_RULE],
        ], [
            'phone.regex' => 'Please enter a valid mobile number (01XXXXXXXXX).',
        ]);

        $user = $this->findUserByPhone($request->phone);
        if (!$user) {
            return redirect()->back()->withInput()->withErrors(['phone' => 'No account found with this phone number.']);
        }

        $error = $this->sendOtp('reset', $request->phone, $request);
        if ($error) {
            return redirect()->back()->withInput()->withErrors(['phone' => $error]);
        }

        // the password is only changed after the code is confirmed
        session()->put('reset_user_id', $user->id);

        return redirect()->route('reset_password');
    }

    public function reset_password()
    {
        if (!session()->has('reset_user_id') || !session()->has('otp_reset')) {
            return redirect()->route('forgot_password');
        }

        return view('auth.reset_password', ['phone' => session('otp_reset.phone')]);
    }

    public function reset_password_post(Request $request)
    {
        if (!session()->has('reset_user_id')) {
            return redirect()->route('forgot_password');
        }

        $this->validate($request, [
            'code' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $error = $this->checkOtp('reset', $request->code, $request);
        if ($error) {
            return redirect()->back()->with('error', $error);
        }

        $user = User::find(session('reset_user_id'));
        session()->forget(['reset_user_id', 'otp_reset']);

        if (!$user) {
            return redirect()->route('forgot_password');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        Toastr::success('Password changed successfully, please login.', 'Success');
        return redirect()->route('login');
    }

    public function forgot_resend(Request $request)
    {
        if (!session()->has('reset_user_id') || !session()->has('otp_reset')) {
            return redirect()->route('forgot_password');
        }

        $error = $this->sendOtp('reset', session('otp_reset.phone'), $request);
        if ($error) {
            return redirect()->back()->with('error', $error);
        }

        return redirect()->back()->with('success', 'Verification code resent successfully.');
    }

    // ---------------- registration ----------------

    // old GET links / refresh after the form moved to POST
    public function verify_get()
    {
        return redirect()->route('register');
    }

    public function verify(Request $request)
    {
        $request->merge(['phone' => normalize_phone($request->phone)]);
        $this->validate($request, [
            'name' => 'required|string|max:100',
            'phone' => ['required', 'max:20', self::PHONE_RULE, 'unique:users'],
            'email' => 'nullable|string|email|max:100|unique:users',
            'address' => 'required|string|max:2000',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'phone.regex' => 'Please enter a valid mobile number (01XXXXXXXXX).',
        ]);

        // older accounts may have the number saved as +880... / 880...
        if ($this->findUserByPhone($request->phone)) {
            return redirect()->back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['phone' => 'The phone has already been taken.']);
        }

        $error = $this->sendOtp('register', $request->phone, $request);
        if ($error) {
            return redirect()->back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['phone' => $error]);
        }

        // keep only a hash of the password while waiting for the code
        session()->put('register', [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('confirm');
    }

    public function confirm()
    {
        if (!session()->has('register') || !session()->has('otp_register')) {
            return redirect()->route('register');
        }

        return view('auth.confirm', ['phone' => session('register.phone')]);
    }

    public function resend(Request $request)
    {
        if (!session()->has('register')) {
            return redirect()->route('register');
        }

        $error = $this->sendOtp('register', session('register.phone'), $request);
        if ($error) {
            return redirect()->back()->with('error', $error);
        }

        return redirect()->back()->with('success', 'Verification code resent successfully.');
    }

    public function confirm_post(Request $request)
    {
        if (!session()->has('register')) {
            return redirect()->route('register');
        }

        $this->validate($request, ['code' => 'required|string']);

        $error = $this->checkOtp('register', $request->code, $request);
        if ($error) {
            return redirect()->back()->with('error', $error);
        }

        $data = session('register');
        session()->forget(['register', 'otp_register']);

        // the number or email may have been registered while waiting for the code
        if ($this->findUserByPhone($data['phone'])
            || ($data['email'] && User::where('email', $data['email'])->exists())) {
            Toastr::error('This phone or email is already registered, please login.', 'Error');
            return redirect()->route('login');
        }

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = $data['password'];
        $user->phone = $data['phone'];
        $user->address = $data['address'];
        $user->save();

        Auth::login($user, true);

        Toastr::success('Register successfully done.', 'Success');
        return redirect()->route('user.dashboard');
    }

    // ---------------- OTP helpers ----------------

    /**
     * Send a new code for $purpose ('register' or 'reset'). Returns an error message, or null on success.
     */
    private function sendOtp($purpose, $phone, Request $request)
    {
        $limiter = app(RateLimiter::class);
        $state = session('otp_' . $purpose);

        if ($state && $state['phone'] === $phone) {
            $wait = self::OTP_RESEND_AFTER - (time() - $state['sent_at']);
            if ($wait > 0) {
                return 'Please wait ' . $wait . ' seconds before requesting a new code.';
            }
        }

        $phoneKey = 'otp-sms-phone:' . $phone;
        $ipKey = 'otp-sms-ip:' . $request->ip();
        if ($limiter->tooManyAttempts($phoneKey, self::SMS_PER_PHONE)
            || $limiter->tooManyAttempts($ipKey, self::SMS_PER_IP)) {
            $wait = max($limiter->availableIn($phoneKey), $limiter->availableIn($ipKey));
            return 'Too many code requests. Please try again in ' . ceil($wait / 60) . ' minutes.';
        }

        $otp = (string) random_int(10000, 99999);
        $message = "Your " . sms_title() . " OTP code is " . $otp . ". It is valid for " . (self::OTP_TTL / 60) . " minutes.";

        if (!sms_send($phone, $message)) {
            return 'Could not send the SMS right now. Please try again a little later.';
        }

        $limiter->hit($phoneKey, self::LIMIT_WINDOW);
        $limiter->hit($ipKey, self::LIMIT_WINDOW);

        session()->put('otp_' . $purpose, [
            'phone' => $phone,
            'code' => Hash::make($otp),
            'expires_at' => time() + self::OTP_TTL,
            'attempts' => 0,
            'sent_at' => time(),
        ]);

        return null;
    }

    /**
     * Check a submitted code for $purpose. Returns an error message, or null if it matches.
     */
    private function checkOtp($purpose, $code, Request $request)
    {
        $key = 'otp_' . $purpose;
        $state = session($key);

        if (!$state) {
            return 'Your code has expired. Please request a new code.';
        }

        $limiter = app(RateLimiter::class);
        $ipKey = 'otp-verify-ip:' . $request->ip();
        if ($limiter->tooManyAttempts($ipKey, self::VERIFY_PER_IP)) {
            return 'Too many attempts. Please try again in ' . ceil($limiter->availableIn($ipKey) / 60) . ' minutes.';
        }
        $limiter->hit($ipKey, self::LIMIT_WINDOW);

        if (time() > $state['expires_at']) {
            return 'Your code has expired. Please request a new code.';
        }

        if ($state['attempts'] >= self::OTP_MAX_ATTEMPTS) {
            return 'Too many wrong attempts. Please request a new code.';
        }

        $code = trim((string) $code);
        if (!preg_match('/^\d{5}$/', $code) || !Hash::check($code, $state['code'])) {
            $state['attempts']++;
            session()->put($key, $state);
            $left = self::OTP_MAX_ATTEMPTS - $state['attempts'];
            return $left > 0
                ? "Sorry, verification code doesn't match. " . $left . " attempts left."
                : 'Too many wrong attempts. Please request a new code.';
        }

        return null;
    }

    /**
     * Find a user by a normalized 01XXXXXXXXX number, also matching older +880 / 880 formats.
     */
    private function findUserByPhone($phone)
    {
        return User::whereIn('phone', [$phone, '+88' . $phone, '88' . $phone])->first();
    }
}

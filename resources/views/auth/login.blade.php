@extends('layouts.frontend.app')

@section('title','Login')

@section('meta')
   
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}?v={{ filemtime(public_path('assets/css/auth.css')) }}">
@endpush

@section('content')
<section class="after-header p-tb-10">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a>
            </li>
            <li><a href="">Login</a></li>
        </ul>
    </div>
</section>
<div class="container ac-layout before-login">
    <div class="panel m-auto">
        <div class="p-head"><h2 class="text-center">Account Login</h2></div>
        <div class="p-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group mb-3">
                    <label>Email / Phone ( আপনার ফোন নম্বর / ইমেইল)</label>
                    <input id="login" type="text"
                           class="form-control{{ $errors->has('phone') || $errors->has('email') ? ' is-invalid' : '' }}"
                           name="login" value="{{ old('phone') ?: old('email') }}" required autofocus placeholder="Email / Phone">
                    
                    @if ($errors->has('phone') || $errors->has('email'))
                        <span class="invalid-feedback">
                            <strong>{{ $errors->first('phone') ?: $errors->first('email') }}</strong>
                        </span>
                    @endif
                </div>
                <div class="form-group mb-3">
                    <label>Password ( পাসওয়ার্ড )</label>
                    <a class="forgot-password" href="{{ route('forgot_password') }}">Forgotten Password?</a>
                    <input id="password" type="password" class="custom_inputbox form-control @error('password') is-invalid @enderror" name="password" required placeholder="Password" autocomplete="current-password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label class="inline" for="rememberme">
                        <input type="checkbox"  type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}> Remember me

                    </label>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            <p class="no-account-text"><span>Don't have an account?</span></p>
            <a class="btn st-outline" href="{{ route('register') }}">Create Your Account</a>
        </div>
    </div>
</div>
    
@endsection

@push('js')


@endpush



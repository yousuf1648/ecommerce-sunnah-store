@extends('layouts.frontend.app')

@section('title','Reset password')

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
            <li><a href="">Reset password</a></li>
        </ul>
    </div>
</section>

<div class="container ac-layout before-login">
    <div class="panel m-auto">
        <div class="p-head"><h2 class="text-center">Reset Password</h2></div>
        <div class="p-body">
        <form method="post" action="{{ route('forgot_password_post') }}">
            @csrf

            <div class="form-group mb-3">
                <label for="phone">Phone Number (আপনার ফোন নম্বর)</label>
                <input id="phone" type="text" class="@error('phone') is-invalid @enderror form-control" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="01XXXXXXXXX">

                @error('phone')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <p class="text-muted" style="font-size: 14px;">We will send a 5 digit verification code to this number.</p>

            <button type="submit" class="btn btn-primary w-100 mb-3"><span>Send Code</span></button>

            <p class="text-center mt-2 mb-0" style="font-size: 14px;">
                Back to <a class="font-weight-bold" href="{{ route('login') }}">Login</a>
            </p>
        </form>
        </div>
    </div>
</div>

@endsection

@push('js')

@endpush
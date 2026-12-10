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
        <div class="p-head"><h2 class="text-center">Set New Password</h2></div>
        <div class="p-body">
            <div class="text-center">
                <p class="text-muted mb-1">Enter the 5 digit code sent to</p>
                <h5 class="mb-1 font-weight-bold">{{ $phone }}</h5>
                <p class="mb-3"><a class="font-weight-bold" href="{{ route('forgot_password') }}">Change Number</a></p>
            </div>

            @if (Session::has('error'))
                <div class="alert alert-danger mt-2" role="alert">
                  {{ Session::get('error') }}
                </div>
            @endif

            @if (Session::has('success'))
                <div class="alert alert-success mt-2" role="alert">
                  {{ Session::get('success') }}
                </div>
            @endif

            <form method="post" action="{{ route('reset_password_post') }}">
                @csrf

                <div class="form-group mb-3">
                    <label for="code">Verification Code (যাচাই কোড)</label>
                    <input id="code" required type="text" name="code" maxlength="5" inputmode="numeric" pattern="[0-9]{5}" autocomplete="one-time-code" placeholder="xxxxx" class="@error('code') is-invalid @enderror form-control text-center">
                    <small class="text-muted">The code is valid for 5 minutes.</small>

                    @error('code')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="password">New Password (নতুন পাসওয়ার্ড)</label>
                    <input id="password" type="password" class="@error('password') is-invalid @enderror form-control" name="password" required autocomplete="new-password" placeholder="New Password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="password-confirm">Confirm Password (পাসওয়ার্ড আবার লিখুন)</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password">
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3"><span>Change Password</span></button>
            </form>

            <form method="post" action="{{ route('forgot_resend') }}" class="text-center" onsubmit="return confirm('Are you sure?')">
                @csrf
                <button type="submit" class="btn btn-link font-weight-bold p-0">Resend Code</button>
            </form>
        </div>
    </div>
</div>

@endsection

@extends('layouts.frontend.app')

@section('title','Register')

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
            <li><a href="">Register</a></li>
        </ul>
    </div>
</section>

<div class="container ac-layout before-login">
    <div class="panel m-auto">
        <div class="p-head">
            <h2 class="text-center">Register Account</h2>
        </div>
        <div class="p-body">
            <form method="get" action="{{ route('verify') }}">
                @csrf
                <input type="hidden" name="rcode" value="cus">
                <div class="form-group mb-3">
                    <label>Name ( আপনার নাম ) *</label>
                    <input id="name" type="text" class="@error('name') is-invalid @enderror form-control" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Name">

                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Email ( আপনার ইমেইল )</label>
                    <input id="email" type="email" class="@error('email') is-invalid @enderror form-control" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="Email">

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Phone ( আপনার ফোন নম্বর ) *</label>
                    <input id="phone" type="text" class=" @error('phone') is-invalid @enderror form-control" name="phone" value="{{ old('phone') }}" required autocomplete="phone" autofocus placeholder="Phone">

                    @error('phone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror 
                </div>

                <div class="form-group mb-3">
                    <label>Address ( আপনার ঠিকানা ) *</label>
                    <textarea id="address" type="text" class="@error('address') is-invalid @enderror form-control" rows="2" name="address" required autocomplete="address" autofocus placeholder="Address">{{ old('address') }}</textarea>
                    @error('address')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Password ( পাসওয়ার্ড ) *</label>
                    <input id="password" type="password" class=" @error('password') is-invalid @enderror form-control" name="password" required autocomplete="new-password"
                    placeholder="Min 6 word.">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Confirm Password ( কনফার্ম পাসওয়ার্ড ) *</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password">
                </div>

                <button type="submit" class="btn btn-primary">Register</button>
                <p class="no-account-text"><span>Already have an account?</span></p>
                <p>If you already have an account with us, please login at the <a href="{{ route('login') }}">login page</a>.</p>
            </form>
        </div>
    </div>
</div>

@endsection

@push('js')

@endpush
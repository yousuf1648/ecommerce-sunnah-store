@extends('layouts.frontend.app')

@section('title','Verify')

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
            <li><a href="">Verify</a></li>
        </ul>
    </div>
</section>
<div class="container ac-layout before-login">
    <div class="panel m-auto">
        <div class="p-head"><h2 class="text-center">Verify your number</h2></div>
        <div class="p-body text-center">
            <p class="text-muted mb-1">Enter your 5 digit verification code</p>
            <h5 class="mb-1 font-weight-bold">{{ $phone }}</h5>
            <p class="mb-3"><a class="font-weight-bold" href="{{ route('register') }}">Change Number</a></p>

            @if (Session::has('error'))
                <div class="alert alert-danger mt-2" role="alert">
                  {!! Session::get('error') !!}
                </div>
            @endif

            @if (Session::has('success'))
                <div class="alert alert-success mt-2" role="alert">
                  {!! Session::get('success') !!}
                </div>
            @endif

            <form method="post" action="{{ route('confirm_post') }}">
                @csrf
                <div class="my-3">
                    <input required type="text" name="code" maxlength="5" inputmode="numeric" pattern="[0-9]{5}" autocomplete="one-time-code" placeholder="xxxxx" class="form-control opt text-center" />
                </div>
                <p><small class="text-muted">The code is valid for 5 minutes.</small></p>
                <button type="submit" class="btn btn-primary btn-block">Continue</button>
            </form>

            <form method="post" action="{{ route('resend') }}" class="mt-3 mb-3" onsubmit="return confirm('Are you sure?')">
                @csrf
                <button type="submit" class="btn btn-link font-weight-bold p-0">Resend Code</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
@endpush

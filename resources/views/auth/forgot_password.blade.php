@extends('layouts.frontend.app')

@section('title','Reset password')

@section('meta')

@endsection

@push('css')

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
        <form method="post" action="{{ route('forgot_password_post') }}">
            @csrf

            <input id="phone" type="text" class="mt-3 @error('phone') is-invalid @enderror form-control" name="phone" value="{{ old('phone') }}" required autocomplete="phone" placeholder="Enter your phone number (আপনার ফোন নম্বর লিখুন)">

            @error('phone')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror

            <br>

            <button type="submit" class="btn btn-primary w-100 m-b-15"><span>Reset Password</span></button>

            <h5 class="text-center mt-3 mb-0">
                Back to <a class="btn-link" href="{{ route('login') }}">Login</a>
            </h5>
            
        </form>
    </div>
</div>

@endsection

@push('js')

@endpush
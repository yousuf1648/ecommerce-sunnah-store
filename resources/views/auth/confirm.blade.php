@extends('layouts.frontend.app')

@section('title','Verify')

@section('meta')

@endsection

@push('css')

@endpush

@section('content')
@extends('layouts.frontend.app')

@section('title','Login')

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
            <li><a href="">Verify</a></li>
        </ul>
    </div>
</section>
<div class="container ac-layout before-login">
    <div class="panel m-auto">
        <div class="p-head"><h2 class="text-center">Verify your number</h2></div>
        <div class="p-body text-center card">
            <p>Enter your 5 digit verification code</p>
            <h5 class="mb-0">{{session()->get('phone')}}</h5>
            @if (session()->get('rcode') == 'afm')
            <h5 class="m-0 p-0"><a class="btn-link" href="{{ route('affiliate') }}">Change</a></h5>
            @else
            <h5 class="m-0 p-0"><a class="btn-link" href="{{ route('register') }}">Change</a></h5>
            @endif
            
            @if (Session::has('error'))
                <div class="alert alert-danger mt-3" role="alert">
                  {!! Session::get('error') !!}
                </div>

            @endif

            @if (Session::has('success'))
                <div class="alert alert-success mt-3" role="alert">
                  {!! Session::get('success') !!}
                </div>

            @endif
            <form method="post" action="{{ route('confirm_post') }}">
                @csrf

                <div class="my-3 px-5 m-b-15">
                    <input required type="text" name="code" maxlength="5" placeholder="xxxxx" class="form-control opt form-control-lg text-center" />
                </div>
                <p><small>Your 5-digit code begins with {{ substr(session()->get('otp'), 0, 1)}}.</small></p>
                <h6 class="mt-4 mb-2"><a href="{{ route('resend') }}" onclick="return confirm('Are you sure?')" class="text-decoration-none orange-color">Resend Code</a></h6>
                <button type="submit" class="btn btn-primary btn-block">Continue</button>
            </form>
        </div>
    </div>
</div>
    
@endsection

@push('js')


@endpush




@endsection

@push('js')

@endpush
@extends('layouts.frontend.app')

@section('title')
	{{$title}}
@endsection
@section('meta')
   <meta name='subject' content='ecommerce'>
   <meta name='title' content='{{$title}} : {{ config('app.name') }}'>
   <meta name='description' content='@if (isset(website()->meta_tag)) {{website()->meta_tag}} @endif'>
   <meta name='keywords' content='@if (isset(website()->meta_keyword)) {{website()->meta_keyword}} @endif'>
   <meta name='copyright' content='websolutionbd24.com'>
   <meta name='author' content='yousuf1648|websolutionbd24.com'>
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/cart.css') }}?v={{ filemtime(public_path('assets/css/cart.css')) }}">
@endpush

@section('content')
<section class="after-header p-tb-10">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a>
            </li>
            <li><a href="">Shopping Cart</a></li>
        </ul>
    </div>
</section>

<section class="ff-cart-page">
    <div class="container">
        <div class="ff-cart-header">
            <h1 class="ff-cart-title">Shopping Cart</h1>
        </div>

        <div id="ff-cart-content" data-qty-url="{{ route('cart_qty') }}">
            @include('layouts.frontend.partial.cart_page')
        </div>
    </div>
</section>
@endsection

@push('js')
@endpush

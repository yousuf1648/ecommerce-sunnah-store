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

        @if(session('cart') && count(session('cart')) > 0)
            <form action="{{ route('cart_update') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="ff-cart-card">
                            <div class="table-responsive">
                                <table class="table ff-cart-table">
                                    <thead>
                                        <tr>
                                            <th class="text-center rs-none">Image</th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th class="text-right rs-none">Unit Price</th>
                                            <th class="text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $total = 0; @endphp
                                        @foreach(session('cart') as $code => $details)
                                            @php
                                                $v = variant($code);
                                                if (!$v) continue;
                                                $total += $v->sale_price * $details['quantity'];
                                            @endphp
                                            <tr>
                                                <input type="hidden" name="code[]" value="{{ $code }}">
                                                <td class="text-center rs-none">
                                                    <a href="{{ route('product_details', $v->Product->slug) }}">
                                                        <img src="{{ Storage::disk('public')->url('product/cropped-'.$v->Product->cover_photo) }}"
                                                            alt="{{ $v->Product->title }}"
                                                            class="ff-cart-thumb" />
                                                    </a>
                                                </td>
                                                <td>
                                                    <a href="{{ route('product_details', $v->Product->slug) }}" class="ff-cart-prod-title">
                                                        {{ $v->Product->title }}
                                                    </a>
                                                    <div class="ff-cart-variant">{!! $v->variant !!}</div>
                                                </td>
                                                <td>
                                                    <div class="ff-cart-qty-wrap">
                                                        <input name="quantity[]" type="number" class="ff-cart-qty-input" value="{{ $details['quantity'] }}" min="1">
                                                        <a href="{{ route('cart_remove', $code) }}" class="ff-cart-remove-btn" title="Remove">
                                                            <i class="material-icons">delete_outline</i>
                                                        </a>
                                                    </div>
                                                </td>
                                                <td class="text-right rs-none">৳{{ number_format($v->sale_price) }}</td>
                                                <td class="text-right font-weight-bold" style="color: #159758;">
                                                    ৳{{ number_format($v->sale_price * $details['quantity']) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="ff-cart-summary-card">
                            <h3 class="ff-cart-summary-title">Order Summary</h3>
                            <div class="ff-cart-summary-row">
                                <span>Sub-Total</span>
                                <strong>৳{{ number_format($total) }}</strong>
                            </div>
                            <div class="ff-cart-summary-row total">
                                <span>Total</span>
                                <span>৳{{ number_format($total) }}</span>
                            </div>

                            <div class="ff-cart-actions">
                                <a href="{{ route('checkout') }}" class="ff-cart-btn-confirm">
                                    <i class="material-icons" style="font-size: 18px;">check_circle</i>
                                    <span>Confirm Order</span>
                                </a>
                                <button type="submit" class="ff-cart-btn-update">Update Cart</button>
                                <a href="{{ route('home') }}" class="ff-cart-btn-continue">
                                    <i class="material-icons" style="font-size: 18px;">arrow_back</i>
                                    <span>Continue Shopping</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @else
            <div class="ff-cart-card ff-cart-empty">
                <i class="material-icons">shopping_basket</i>
                <h4>আপনার কার্টটি বর্তমানে খালি</h4>
                <p class="text-muted mb-4">নতুন পণ্য কার্টে যোগ করতে শপ ভিজিট করুন।</p>
                <a href="{{ route('home') }}" class="ff-cart-btn-confirm" style="display: inline-flex; padding: 0 28px;">
                    Continue Shopping
                </a>
            </div>
        @endif
    </div>
</section>
@endsection

@push('js')
@endpush

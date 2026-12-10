@extends('layouts.frontend.app')

@section('title','Success')

@section('meta')
   <meta name='subject' content='ecommerce'>
   <meta name='title' content='Success || {{ config('app.name') }}'>
   <meta name='description' content='@if (isset(website()->meta_tag)) {{website()->meta_tag}} @endif'>
   <meta name='keywords' content='@if (isset(website()->meta_keyword)) {{website()->meta_keyword}} @endif'>
   <meta name='copyright' content='websolutionbd24.com'>
   <meta name='author' content='yousuf1648|websolutionbd24.com'>
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/success.css') }}?v={{ filemtime(public_path('assets/css/success.css')) }}">
@endpush

@section('content')
<section class="ff-success-section">
    <div class="ff-success-card">
        <div class="ff-success-icon">
            <i class="material-icons">check_circle</i>
        </div>

        <h1>অর্ডারটি সফল হয়েছে!</h1>

        <div class="ff-order-id-badge">অর্ডার আইডি: #{{ $order->order_code }}</div>

        <div class="ff-success-message">
            <p>
                প্রিয় গ্রাহক, আপনি সফলভাবে আপনার অর্ডারটি <strong>{{ isset(website()->title) ? website()->title : config('app.name') }}</strong>-এ প্লেস করেছেন।
                অর্ডার যাচাই করার পর আমরা আপনার ফোনে একটি কনফার্মেশন কল/SMS পাঠাবো এবং দ্রুত পণ্যটি কুরিয়ার করা হবে।
            </p>
        </div>

        <div class="ff-success-actions">
            <a href="{{ route('home') }}" class="ff-success-btn-primary">
                <i class="material-icons" style="font-size: 18px;">shopping_bag</i>
                <span>Continue Shopping</span>
            </a>
            <a href="{{ \App\Http\Controllers\OrderTrackController::invoice_url($order) }}" class="ff-success-btn-outline">
                <i class="material-icons" style="font-size: 18px;">receipt_long</i>
                <span>View Invoice</span>
            </a>
            @auth
                <a href="{{ route('user.my_order') }}" class="ff-success-btn-outline">
                    <i class="material-icons" style="font-size: 18px;">local_shipping</i>
                    <span>My Orders</span>
                </a>
            @endauth
        </div>
    </div>
</section>
@endsection

@push('js')
@endpush

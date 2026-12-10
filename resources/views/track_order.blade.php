@extends('layouts.frontend.app')

@section('title')
    {{ $title }}
@endsection

@section('meta')
   <meta name="robots" content="noindex">
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/track-order.css') }}?v={{ filemtime(public_path('assets/css/track-order.css')) }}">
@endpush

@section('content')
<section class="after-header p-tb-10">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a></li>
            <li><a href="{{ route('track_order') }}">Track Order</a></li>
        </ul>
    </div>
</section>

<section class="ff-track-page">
    <div class="container">
        <div class="ff-track-wrap">
            <div class="ff-track-card">
                <div class="ff-track-head">
                    <i class="material-icons">local_shipping</i>
                    <div>
                        <h1>অর্ডার ট্র্যাক করুন</h1>
                        <p>অর্ডার করার সময় দেওয়া ফোন নম্বর ও অর্ডার আইডি লিখুন।</p>
                    </div>
                </div>

                @if (!empty($error))
                    <div class="ff-track-alert">
                        <i class="material-icons">error_outline</i> {{ $error }}
                    </div>
                @endif

                <form action="{{ route('track_order_result') }}" method="POST" class="ff-track-form">
                    @csrf
                    <div class="form-group">
                        <label for="track_phone">ফোন নম্বর</label>
                        <input type="tel" id="track_phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               placeholder="01XXXXXXXXX" value="{{ old('phone', request('phone')) }}" maxlength="20" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="track_code">অর্ডার আইডি</label>
                        <input type="text" id="track_code" name="order_code" class="form-control @error('order_code') is-invalid @enderror"
                               placeholder="যেমন: {{ website()->b_code ?? 'SS' }}0001" value="{{ old('order_code', request('order_code')) }}" maxlength="30" required>
                        @error('order_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="ff-track-btn">
                        <i class="material-icons">search</i> Track Order
                    </button>
                </form>

                @auth
                    <p class="ff-track-note">লগইন করা আছেন? <a href="{{ route('user.my_order') }}">My Orders</a>-এ আপনার সব অর্ডার দেখুন।</p>
                @endauth
            </div>

            @if (!empty($order))
                @php
                    $steps = [
                        'Pending'   => ['অর্ডার গ্রহণ করা হয়েছে', 'receipt_long'],
                        'Confirmed' => ['অর্ডার কনফার্ম হয়েছে', 'task_alt'],
                        'Delivered' => ['কুরিয়ারে পাঠানো হয়েছে', 'local_shipping'],
                        'Successed' => ['ডেলিভারি সম্পন্ন', 'inventory_2'],
                    ];
                    $keys = array_keys($steps);
                    $current = array_search($order->order_status, $keys);
                    $stopped = [
                        'Canceled' => 'অর্ডারটি বাতিল করা হয়েছে।',
                        'Return'   => 'অর্ডারটি ফেরত (Return) এসেছে।',
                        'Refund'   => 'অর্ডারের টাকা ফেরত (Refund) দেওয়া হয়েছে।',
                    ];
                @endphp

                <div class="ff-track-card ff-track-result">
                    <div class="ff-track-result-head">
                        <div>
                            <span class="ff-track-label">অর্ডার আইডি</span>
                            <strong>#{{ $order->order_code }}</strong>
                            <small>{{ $order->created_at->format('d M Y, h:i A') }}</small>
                        </div>
                        <a href="{{ $invoice_url }}" class="ff-track-invoice-btn">
                            <i class="material-icons">receipt_long</i> Invoice
                        </a>
                    </div>

                    @if (isset($stopped[$order->order_status]))
                        <div class="ff-track-alert">
                            <i class="material-icons">info_outline</i> {{ $stopped[$order->order_status] }}
                        </div>
                    @else
                        <ol class="ff-track-steps">
                            @foreach ($steps as $key => $step)
                                @php $i = array_search($key, $keys); @endphp
                                <li class="{{ $current !== false && $i < $current ? 'done' : '' }} {{ $current === $i ? 'current' : '' }}">
                                    <span class="ff-track-dot"><i class="material-icons">{{ $step[1] }}</i></span>
                                    <span class="ff-track-step-text">{{ $step[0] }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @endif

                    <ul class="ff-track-items">
                        @foreach (order_products($order->edit_code) as $item)
                            <li>
                                <span class="ff-track-item-name">
                                    {{ $item->Product ? $item->Product->title : $item->title }}
                                    @if ($item->variant)<small>{!! $item->variant !!}</small>@endif
                                </span>
                                <span class="ff-track-item-qty">{{ number_format($item->sell_price) }}৳ × {{ $item->quantity }}</span>
                                <strong>{{ number_format($item->sub_total) }}৳</strong>
                            </li>
                        @endforeach
                    </ul>

                    <div class="ff-track-totals">
                        <div><span>Subtotal</span><span>{{ number_format($order->subtotal) }}৳</span></div>
                        <div><span>Shipping</span><span>{{ number_format($order->shipping_charge) }}৳</span></div>
                        @if ($order->discount > 0)
                            <div class="text-success"><span>Discount</span><span>-{{ number_format($order->discount) }}৳</span></div>
                        @endif
                        @if ($order->advance > 0)
                            <div><span>Advance Paid</span><span>{{ number_format($order->advance) }}৳</span></div>
                        @endif
                        <div class="ff-track-grand"><span>Total</span><span>{{ number_format($order->total) }}৳</span></div>
                        <div class="ff-track-due"><span>Due (ডেলিভারির সময় দিতে হবে)</span><span>{{ number_format($order->total - $order->advance) }}৳</span></div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

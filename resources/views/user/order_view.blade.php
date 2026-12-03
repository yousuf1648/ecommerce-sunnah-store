@extends('layouts.frontend.app')

@section('title')
    {{$title}}
@endsection

@section('meta')
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/user-panel.css') }}?v={{ filemtime(public_path('assets/css/user-panel.css')) }}">
@endpush

@section('content')
<section class="after-header p-tb-10">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a>
            </li>
            <li><a href="{{ route('user.my_order') }}">My Orders</a></li>
            <li><a href="">Order #{{ $order->order_code }}</a></li>
        </ul>
    </div>
</section>

<main class="p-tb-15">
  <div class="container account-container custom-account-container">
    <div class="row">
      <div class="sidebar widget widget-dashboard mb-lg-0 mb-3 col-md-3 order-0">
        <div class="p-15 ws-box m-b-15">
          @include('layouts.frontend.partial.coustomer_sidebar')
        </div>
      </div>

      <div class="col-md-9 order-lg-last order-1 tab-content">
        <div class="ff-order-head">
            <div>
                <h3 class="mb-1" style="font-size: 20px; font-weight: 800; color: #212b36;">
                    Order #{{ $order->order_code }}
                </h3>
                <span class="text-muted" style="font-size: 13px;">
                    Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                </span>
            </div>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <span class="ff-order-status-pill">{{ $order->order_status }}</span>
                <a href="{{ route('user.my_order') }}" class="ff-back-orders-btn">
                    <i class="material-icons" style="font-size: 16px;">arrow_back</i> Back
                </a>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="card h-100">
                    <div class="card-header"><h4>Customer Information</h4></div>
                    <div class="card-body">
                        <h6><strong>Name:</strong> {{ $order->name }}</h6>
                        <h6><strong>Phone:</strong> {{ $order->phone }}</h6>
                        <h6 class="mb-0"><strong>Address:</strong> {{ $order->address }}</h6>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><h4>Payment Information</h4></div>
                    <div class="card-body">
                        <h6><strong>Payment Method:</strong> {{ $order->payment_method }}</h6>
                        <h6><strong>Payment Status:</strong> <span class="ff-pay-status">{{ $order->status }}</span></h6>
                        @if ($order->advance > 0)
                            <h6><strong>{{ $order->advance_method ?: 'Account' }}:</strong> {{ $order->ac_no }}</h6>
                            <h6 class="mb-0"><strong>Transaction ID:</strong> {{ $order->adv_trans_id }}</h6>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <td width="10%">Photo</td>
                        <td width="46%">Product Name</td>
                        <td width="14%">Price</td>
                        <td width="10%">Qty</td>
                        <td width="20%" class="text-right">Subtotal</td>
                    </tr>
                </thead>
                <tbody>
                    @foreach(order_products($order->edit_code) as $orderproduct)
                        <tr>
                            <td>
                                <img src="{{ Storage::disk('public')->url('product/cropped-'.$orderproduct->Product->cover_photo) }}" class="ff-order-thumb" alt="{{ $orderproduct->Product->title }}">
                            </td>
                            <td>
                                <strong style="color: #212b36;">{{ $orderproduct->Product->title }}</strong><br />
                                <small class="text-muted">ID #{{ $orderproduct->Product->product_code }}</small>
                                @if ($orderproduct->variant)
                                    <br><small class="text-muted">{!! $orderproduct->variant !!}</small>
                                @endif
                            </td>
                            <td>৳{{ number_format($orderproduct->sell_price) }}</td>
                            <td>{{ number_format($orderproduct->quantity) }}</td>
                            <td class="text-right font-weight-bold">৳{{ number_format($orderproduct->sub_total) }}</td>
                        </tr>
                    @endforeach

                    <tr>
                        <td colspan="4" class="text-right text-muted">Subtotal</td>
                        <td class="text-right"><strong>৳{{ number_format($order->subtotal) }}</strong></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-right text-muted">Shipping Charge</td>
                        <td class="text-right"><strong>৳{{ number_format($order->shipping_charge) }}</strong></td>
                    </tr>

                    @if ($order->discount > 0)
                        <tr>
                            <td colspan="4" class="text-right text-success">Discount ({{ $order->coupon }})</td>
                            <td class="text-right text-success"><strong>-৳{{ number_format($order->discount) }}</strong></td>
                        </tr>
                    @endif

                    <tr style="background: #f9fafb;">
                        <td colspan="4" class="text-right"><strong>Grand Total</strong></td>
                        <td class="text-right"><strong style="font-size: 16px; color: #212b36;">৳{{ number_format($order->total) }}</strong></td>
                    </tr>

                    <tr>
                        <td colspan="4" class="text-right text-muted">Advance Paid</td>
                        <td class="text-right">৳{{ number_format($order->advance) }}</td>
                    </tr>

                    <tr style="background: #f0fdf4;">
                        <td colspan="4" class="text-right"><strong style="color: #15803d;">Due Amount</strong></td>
                        <td class="text-right"><strong style="font-size: 16px; color: #15803d;">৳{{ number_format($order->total - $order->advance) }}</strong></td>
                    </tr>
                </tbody>
            </table>

            @if ($order->comments)
                <div class="mt-3 p-3" style="background: #f9fafb; border-radius: 10px; border: 1px solid #e5e7eb;">
                    <strong>Comments:</strong> {{ $order->comments }}
                </div>
            @endif
        </div>
      </div>
    </div>
  </div>
</main>
@endsection

@push('js')
@endpush

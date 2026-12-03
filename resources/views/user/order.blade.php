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
            <li><a href="">{{$title}}</a></li>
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
        <div class="">
          <div class="my-account">
              <div class="page-title">
                  <h3 class="m-b-15">My Orders</h3>
              </div>
              <div class="table-responsive">
                  <table class="table table-bordered bg-white" style="font-size:14px;background-color:#FFF;">
                      <thead>
                          <tr>
                              <td>SL.</td>
                              <td>Order ID</td>
                              <td>Order Date</td>
                              <td>Total</td>
                              <td>Pyment Method</td>
                              <td>Pyment Status</td>
                              <td>Status</td>
                              <td class="text-center">Action</td>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach($orders as $key=>$order)
                              <tr>
                                  <td>{{ $key+1 }}</td>
                                  <td>{{ $order->order_code }}</td>
                                  <td>{{ $order->created_at->format('d M Y h:i A') }}</td>
                                  <td><strong>{{ number_format($order->total) }}<sup>৳</sup></strong></td>
                                  <td>{{ $order->payment_method }}</td>
                                  <td>{{ $order->status }}</td>
                                  <td>{{ $order->order_status }}</td>
                                  <td class="text-center">
                                      @if ($order->order_status == 'Pending')
                                          <a href="{{ route('user.order_cancel',$order->id) }}" onclick="return confirm('Are you sure to cancel order?')" class="btn btn-danger btn-sm px-3 py-2" style="margin-bottom: 2px;">
                                              Cancel
                                          </a>
                                      @endif

                                      @if ($order->order_status == 'Delivered')
                                          <a href="{{ route('user.order_success',$order->id) }}" class="btn btn-success btn-sm px-3 py-2" style="margin-bottom: 2px;">
                                              Success
                                          </a>
                                      @endif
                                      <a href="{{ route('user.order_view',$order->id) }}" class="btn btn-sm px-3 py-2" > Details </a>
                                  </td>

                                  
                              </tr>
                          @endforeach
                      </tbody>
                  </table>
                  {{$orders->onEachSide(2)->links()}}
              </div>
          </div>
        </div>

      </div><!-- End .tab-content -->
    </div><!-- End .row -->
  </div><!-- End .container -->
</main><!-- End .main -->

@endsection

@push('js')


@endpush
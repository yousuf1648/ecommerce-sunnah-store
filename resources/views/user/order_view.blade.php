@extends('layouts.frontend.app')

@section('title')
    {{$title}}
@endsection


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
          <h4 class="checkout-sep" style="font-size: 20px; font-weight: 600;">Order # {{$order->order_code}} <span class="badge badge-warning">{{$order->order_status}}</span></h4>

          <div class="box-border row">
              <div class="col-md-12">
                  <div class="card">
                      <div class="card-header"><h4 style="font-size: 14px; font-weight: 600;">Customer Information</h4></div>
                      <div class="card-body">
                          <h6><strong>Name</strong> : {{$order->name}}</h6>
                          <h6><strong>Phone</strong> : {{$order->phone}}</h6>
                          <h6><strong>Address</strong> : {{$order->address}}</h6>
                      </div>
                  </div>
              </div>

              <div class="col-md-12">
                  <div class="card my-3">
                      <div class="card-body">
                          <h6><strong>PAYMENT METHOD:</strong> {{$order->payment_method}}</h6>
                          <h6><strong>PAYMENT STATUS:</strong> {{$order->status}}</h6>
                      </div>
                  </div>
              </div>

              <div class="col-md-12 table-responsive">
                  <table class="table table-bordered" style="font-size: 14px; background-color: #fff;">
                      <thead>
                          <tr>
                              <td width="10%">Photo</td>
                              <td width="50%">Product Name</td>
                              <td width="10%">Price</td>
                              <td width="7%">Qty</td>
                              <td width="10%">Subtotal</td>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach(order_products($order->edit_code) as $key=>$orderproduct)

                            <tr>                                
                              <td><img src="{{ Storage::disk('public')->url('product/cropped-'.$orderproduct->Product->cover_photo) }}" style="height: 75px;width: auto;"></td>
                              <td>
                                    <strong>{{ $orderproduct->Product->title }}</strong><br />
                                    <small>ID # {{$orderproduct->Product->product_code}}</small>

                                    <br>
                                    <small>
                                        {!! $orderproduct->variant !!}
                                    </small>
                              </td>
                              <td><strong>{{ number_format($orderproduct->sell_price) }}</strong><sup>৳</sup></td>
                              <td><strong>{{ number_format($orderproduct->quantity) }}</strong></td>
                              <td><strong>{{ number_format($orderproduct->sub_total) }}</strong><sup>৳</sup></td>
                            </tr>
                          @endforeach

                          <tr>
                              <td colspan="4" style="text-align: right;">Subtotal</td>
                              <td><strong>{{ number_format($order->subtotal) }}</strong><sup>৳</sup></td>
                          </tr>
                          <tr>
                              <td colspan="4" style="text-align: right;">Shipping Charge</td>
                              <td><strong>{{ number_format($order->shipping_charge) }}</strong><sup>৳</sup></td>
                          </tr>

                            @if ($order->discount>0)
                                <tr>
                                    <td colspan="4" style="text-align: right;"><strong>Discount on ({{ $order->coupon }})</strong></td>
                                    <td><strong>{{ number_format($order->discount) }}</strong><sup>৳</sup></td>
                                </tr>
                            @endif

                          <tr>
                              <td colspan="4" style="text-align: right;"><strong>Grand Total</strong></td>
                              <td><strong>{{ number_format($order->total) }}</strong><sup>৳</sup></td>
                          </tr>

                          <tr>
                              <td colspan="4" style="text-align: right;">Advance Paid</td>
                              <td>{{ number_format($order->advance) }}<sup>৳</sup></td>
                          </tr>

                          @if ($order->advance>0)
                              <tr>
                                  <td colspan="4" style="text-align: right;">{{ $order->advance_method }}</td>
                                  <td>{{ $order->ac_no }}<sup></sup></td>
                              </tr>

                              <tr>
                                  <td colspan="4" style="text-align: right;">Transaction ID</td>
                                  <td>{{ $order->adv_trans_id }}</td>
                              </tr>
                          @endif

                          <tr>
                              <td colspan="4" style="text-align: right;"><strong>Due Amount</strong></td>
                              <td><strong>{{ number_format($order->total-$order->advance) }}</strong><sup>৳</sup></td>
                          </tr>
                      </tbody>
                  </table>

                    @if ($order->comments)
                        <p><strong>Comments: </strong> {{$order->comments}}</p>
                    @endif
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
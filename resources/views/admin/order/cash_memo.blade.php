<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{$title}}</title>
  <link rel="stylesheet" href="{{ asset('backend/css/styles.min.css') }}"/>
  <link rel="stylesheet" href="{{ asset('backend/css/bootstrap.min.css') }}">
</head>
<body onload="window.print();">
  <div class="mb-4" id="printableArea">
    <div class="white-box">
      <div class="row">
          <div class="col-md-12 text-center">
            <img class="img-responsive" style="height: 60px;margin: 0 auto;" src="{{ Storage::disk('public')->url('logo/'.website()->logo) }}">
            <h3>Invoice</h3>
          </div>

          <div class="col-md-6">
            <strong>Order No : {{$order->order_code}}</strong>
          </div>

          <div class="col-md-6 text-right">
              Date : {{ $order->created_at->format('d/m/Y') }}<br>
          </div>
      </div>
      <hr style="margin: 0.5rem auto 2.2rem;">

      <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                  Customer Information
                </div><!-- End .card-header -->

                <div class="panel-body">
                    <p>
                      <strong>Name : </strong> {{$order->name}}<br>
                      <strong>Phone : </strong> {{$order->phone}}<br>
                      <strong>Address : </strong> {{$order->address}}
                    </p>
                </div><!-- End .card-body -->
            </div><!-- End .card -->
        </div><!-- End .col-md-6 -->
    </div><!-- End .row -->


      <div class="well" style="min-height: auto;">
          <p>
              <strong>Payment method :</strong> {{$order->payment_method}} <br>
              <strong>Payment status :</strong> {{$order->status}}
          </p>
      </div>

      <div class="table-responsive">
          <table class="table table-bordered" style="font-size: 14px; background-color: #fff;">
              <thead>
                  <tr>
                      <th width="10%">Photo</th>
                      <th width="50%">Product Name</th>
                      <th width="10%">Price</th>
                      <th width="7%">Qty</th>
                      <th width="10%">Subtotal</th>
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
                      <td colspan="4" style="text-align: right;">Discount on ({{ $order->coupon }})</td>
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

      <div class="row">
        <div class="col-md-6">
          <address>
            <strong>Phone</strong> : {!!website()->phone!!}<br>
            <strong>Email</strong> : {{website()->email}}<br>
            <strong>Address</strong> : {{website()->address}}

          </address>
        </div>
        <div class="col-md-6 text-right">
          <br><br>
          <strong>Signature :</strong> ..................................................................................................
        </div>
      </div>
    </div>
  </div>


  <script src="{{ asset('backend/js/jquery.min.js') }}"></script>
  <script src="{{ asset('backend/js/bootstrap.min.js') }}"></script>
</body>
</html>

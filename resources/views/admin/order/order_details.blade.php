@extends('layouts.backend.app')

@section('title')
    {{$title}}
@endsection

@push('css')

@endpush

@section('content')
<br>
<div class="mb-4 clearfix">
  <div class="white-box">
    <div class="row">
        <div class="col-md-6">
            <h4>ORDER: {{$order->order_code}} <span class="label label-warning">{{$order->order_status}}</span></h4>
        </div>
        <div class="col-md-6">
            <span class="pull-right">
                Date : {{ $order->created_at->format('d M Y h:i A') }}
                <form id="status_form_{{$order->id}}" action="{{ route('admin.order_status_change') }}" method="POST" >
                    @csrf
                        <input type="hidden" name="order_id" 
                        value="{{$order->id}}">
                        <input type="hidden" name="redirect_to" value="{{ url()->full() }}">

                        <div class="form-group row">
                            <label for="" class="col-xs-5 col-form-label">Status :</label>
                            <div class="col-xs-7 text-right">                      
                                <select name="order_status" id="order_status" onchange="this.form.submit()" >
                                    @foreach (App\Services\OrderStatus::ALL as $st)
                                        <option value="{{ $st }}" @if ($order->order_status == $st) selected @endif>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                </form>
            </span>
        </div>
    </div>
    <hr style="margin: 0.5rem auto 2.2rem;">

    @php
        $level = $order->riskLevel();
        $levelText = ['low' => 'নিরাপদ', 'medium' => 'সন্দেহজনক', 'high' => 'ঝুঁকিপূর্ণ'][$level];
        $levelClass = ['low' => 'success', 'medium' => 'warning', 'high' => 'danger'][$level];
    @endphp
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Customer Information
                    @if ($order->source == 'landing')
                        <span class="label label-info pull-right">Landing page{{ $order->landingPage ? ': '.$order->landingPage->slug : '' }}</span>
                    @endif
                </div>

                <div class="panel-body">
                    <p>
                        <strong>Name : </strong> {{$order->name}}<br>
                        <strong>Phone : </strong> {{$order->phone}}
                        <a href="tel:{{ $order->phone }}" class="btn btn-default btn-xs"><i class="fa fa-phone"></i> Call</a><br>
                        <strong>Address : </strong> {{$order->address}}
                        @if ($order->ip)
                            <br><small class="text-muted">IP: {{ $order->ip }}</small>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel panel-{{ $levelClass }}">
                <div class="panel-heading">
                    Fake order check: <strong>{{ $levelText }}</strong> (Risk {{ $order->risk_score }}/100)
                    @if ($isBlocked) <span class="label label-default pull-right">BLOCKED</span> @endif
                </div>
                <div class="panel-body">
                    <p style="margin-bottom:6px;">
                        এই নম্বরের আগের অর্ডার:
                        মোট <strong>{{ $history['total'] }}</strong> ·
                        সফল <strong class="text-success">{{ $history['delivered'] }}</strong> ·
                        বাতিল/ফেরত <strong class="text-danger">{{ $history['returned'] }}</strong> ·
                        চলমান <strong>{{ $history['open'] }}</strong>
                        @if ($history['total'] > 0)
                            <a href="{{ route('admin.order_search', ['search' => $order->phone]) }}">(দেখুন)</a>
                        @endif
                    </p>
                    @if ($order->riskFlags())
                        <ul style="padding-left:18px;margin-bottom:8px;">
                            @foreach ($order->riskFlags() as $flag)
                                <li>{{ App\Services\FraudGuard::label($flag) }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if (!$isBlocked && staff_can('customers'))
                        <form action="{{ route('admin.fraud.block') }}" method="POST" class="form-inline" onsubmit="return confirm('{{ $order->phone }} নম্বর block করবেন? এই নম্বর থেকে আর অর্ডার আসবে না।')">
                            @csrf
                            <input type="hidden" name="phone" value="{{ $order->phone }}">
                            <input type="text" name="reason" class="form-control input-sm" placeholder="কারণ (ঐচ্ছিক)" value="Fake order {{ $order->order_code }}">
                            <button class="btn btn-danger btn-xs"><i class="fa fa-ban"></i> নম্বর Block</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-info">
        <div class="panel-heading"><i class="fa fa-truck"></i> Courier (Steadfast)</div>
        <div class="panel-body">
            @if ($order->consignment_id)
                <p style="margin:0 0 8px;">
                    <strong>Consignment ID:</strong> {{ $order->consignment_id }} &nbsp;
                    <strong>Tracking:</strong> {{ $order->tracking_code }} &nbsp;
                    <strong>Status:</strong> <span class="label label-default">{{ App\Services\Steadfast::label($order->courier_status) }}</span> &nbsp;
                    <small class="text-muted">পাঠানো: {{ optional($order->courier_sent_at)->format('d M Y h:i A') }}</small>
                </p>
                <form action="{{ route('admin.courier.sync', $order->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-default btn-xs"><i class="fa fa-refresh"></i> স্ট্যাটাস আপডেট</button>
                </form>
            @elseif (in_array($order->order_status, App\Order::STOCK_RETURN_STATUSES))
                <p class="text-muted" style="margin:0;">বাতিল/ফেরত অর্ডার কুরিয়ারে পাঠানো যায় না।</p>
            @else
                <form action="{{ route('admin.courier.send', $order->id) }}" method="POST" onsubmit="return confirm('Steadfast-এ পাঠাবেন? COD: {{ number_format($order->due()) }}৳')">
                    @csrf
                    <button class="btn btn-primary btn-sm"><i class="fa fa-truck"></i> Steadfast-এ পাঠান (COD {{ number_format($order->due()) }}৳)</button>
                    <small class="text-muted">পাঠালে অর্ডার "Delivered" (কুরিয়ারে হস্তান্তর) হবে এবং গ্রাহক ট্র্যাকিং কোডসহ SMS পাবেন।</small>
                </form>
            @endif
        </div>
    </div>

    @if ($mergeable->count() && staff_can('order_delete') && !$order->consignment_id)
        <div class="alert alert-warning">
            <strong>একই নম্বর থেকে আরও {{ $mergeable->count() }}টি চলমান অর্ডার আছে।</strong>
            একসাথে পাঠাতে চাইলে এই অর্ডারে merge করুন (প্রোডাক্টগুলো এখানে চলে আসবে, ডেলিভারি চার্জ এই অর্ডারেরটাই থাকবে, অন্য অর্ডারটি মুছে যাবে)।
            <div style="margin-top:8px;">
                @foreach ($mergeable as $m)
                    <form action="{{ route('admin.order_merge', $order->id) }}" method="POST" style="display:inline-block;margin:0 6px 6px 0;" onsubmit="return confirm('{{ $m->order_code }} এই অর্ডারে merge করবেন?')">
                        @csrf
                        <input type="hidden" name="source_id" value="{{ $m->id }}">
                        <button class="btn btn-warning btn-xs">{{ $m->order_code }} ({{ number_format($m->total) }}৳, {{ $m->order_status }}) → merge</button>
                    </form>
                @endforeach
            </div>
        </div>
    @endif
    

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
                    <td>@if ($orderproduct->Product)<img src="{{ Storage::disk('public')->url('product/cropped-'.$orderproduct->Product->cover_photo) }}" style="height: 75px;width: auto;">@endif</td>
                    <td>
                        <strong>{{ $orderproduct->Product ? $orderproduct->Product->title : $orderproduct->title }}</strong><br />
                        @if ($orderproduct->Product)<small>ID # {{$orderproduct->Product->product_code}}</small>@else<small class="text-danger">প্রোডাক্টটি মুছে ফেলা হয়েছে</small>@endif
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
  </div>

  <button data-toggle="modal" data-target="#create" class="btn btn-success btn-xs pull-left">Update</button>

  <a href="{{ route('admin.cash_memo',$order->id) }}" target="_blank" class="btn btn-warning btn-xs pull-right"><i class="fa fa-print"></i> Invoice</a>
  @if (staff_can('order_delete'))
    <form action="{{ route('admin.order_destroy', $order->id) }}" method="POST" class="pull-right" style="margin-right:8px;" onsubmit="return confirm('{{ $order->order_code }} অর্ডারটি পুরোপুরি মুছে ফেলবেন? এটা ফেরত আনা যাবে না।')">
      @csrf @method('DELETE')
      <button class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</button>
    </form>
  @endif
</div>


<!-- Create Modal -->
<div class="modal fade" id="create" role="dialog">
  <div class="modal-dialog">
  
    <!--Create Modal content-->
    <div class="modal-content">
     <form action="{{ route('admin.order_update') }}" method="POST">
         @csrf

      <div class="modal-header">
        <h4 class="modal-title">Order Update</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="order_id" value="{{$order->id}}">
        <div class="">
            <div class="form-group">
                <label>আপনার নাম * </label>
                <input type="text" class="form-control" name="name" placeholder="আপনার নাম লিখুন" required value="{{$order->name}}">
            </div>
  
            <div class="form-group">
                <label>আপনার ফোন নম্বর *</label>
                <input required type="text" id="phone" class="form-control" placeholder="আপনার ১১ সংখ্যার ফোন নম্বর টি লিখুন" name="phone" maxlength="11" minlength="11" value="{{$order->phone}}">
            </div>
            <div class="form-group">
                <label>আপনার ঠিকানা *</label>
                <textarea rows="3" class="form-control" name="address" placeholder="আপনার সম্পূর্ণ ঠিকানা লিখুন। ঢাকার বাহিরে হলে জেলা, উপজেলা উল্লেখ করুন। " required>{{$order->address}}</textarea>
            </div>
  
            <div class="form-group">
                <label>আপনার কোন মন্তব্য থাকলে এখানে লিখুন</label>
                <textarea rows="2" class="form-control" name="comments" placeholder="আপনার কোন মন্তব্য থাকলে এখানে লিখুন">{{$order->comments}}</textarea>
            </div>
            
          <div class="form-group">
              <label>Shipping Charge *</label>
              <input type="number" required id="shipping_charge" class="form-control" placeholder="Advance" name="shipping_charge" value="{{$order->shipping_charge}}">
          </div>

          <div class="form-group">
              <label>Advance *</label>
              <input type="text" id="advance" class="form-control" placeholder="Advance" name="advance" value="{{$order->advance}}">
          </div>

          <div class="form-group clearfix">
              <label>Select Payment Method *</label>
              <select name="advance_method" class="form-control">
                  <option value="">Select One</option>
                  <option @if ($order->advance_method=="Bkash")
                    selected 
                  @endif value="Bkash">Bkash</option>
                  <option @if ($order->advance_method=="Rocket")
                    selected 
                  @endif value="Rocket">Rocket</option>
                  <option @if ($order->advance_method=="Nagad")
                    selected 
                  @endif value="Nagad">Nagad</option>
              </select>
          </div>

          <div class="form-group">
              <label>Sender Number *</label>
              <input type="text" id="ac_no" class="form-control" placeholder="Sender phone number" name="ac_no" value="{{$order->ac_no}}">
          </div>

          <div class="form-group">
              <label>Transaction ID *</label>
              <input type="text" id="adv_trans_id" class="form-control" placeholder="বিকাশ/নগদ/রকেট এর Transiction ID লিখুন।" name="adv_trans_id" value="{{$order->adv_trans_id}}">
          </div>
          
        </div>

      </div>
      <div class="modal-footer">
            <button type="submit" class="btn btn-success btn-xs">Update</button>
                                                                      
      </div>
    </form>
    </div>
    
  </div>
</div> {{-- model end --}}
    
@endsection

@push('js')

@endpush
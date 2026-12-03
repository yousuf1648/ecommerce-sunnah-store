@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@push('css')

@endpush

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-4"> 
            <h4 class="box-title">{{$order_status}} Order</h4>
        </div>
        <div class="col-lg-8 col-sm-8 col-md-8 text-right">
            <form action="{{ route('admin.order_search') }}" method="get">
                <input type="date" name="from" id="" value="{{$from}}">
                To
                <input type="date" name="to" id="" value="{{$to}}">

                
                <select name="order_status" id="order_status" >
                    <option value="">Select One</option>
                    <option 
                @if ($order_status=='Pending') selected @endif
                    value="Pending">Pending</option>
                    <option 
                @if ($order_status=='Confirmed') selected @endif
                    value="Confirmed">Confirmed</option>
                    
                    <option 
                @if ($order_status=='Delivered') selected @endif
                    value="Delivered">Delivered</option>
                    <option 
                @if ($order_status=='Successed') selected @endif
                    value="Successed">Successed</option>
                
                    <option 
                @if ($order_status=='Return') selected @endif
                    value="Return">Return</option>
                    
                    <option 
                @if ($order_status=='Refund') selected @endif
                    value="Refund">Refund</option>

                    <option 
                @if ($order_status=='Canceled') selected @endif
                    value="Canceled">Canceled</option>
                </select>

                <input name="search" type="text" id="search" placeholder="Order code" title="Order code" value="{{$search}}">
                
                <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div>
    </div>
    <!-- /.col-lg-12 -->
</div>

<div class="mb-4">
    <div class="white-box">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th width="4%">
                        SL.
                    </th>
                    <th class="text-center" width="8%">Date</th>
                    <th class="text-center" width="7%">Order ID</th>
                    <th class="text-center" width="12%">Customer</th>
                    <th class="text-center" width="23%">Product</th>
                    <th class="text-center" width="6%">Total</th>
                    <th class="text-center" width="6%">Advance</th>
                    <th class="text-center" width="5%">Due</th>
                    <th class="text-center" width="12%">Payment</th>
                    <th class="text-center" width="5%">P.Status</th>
                    <th class="text-center" width="5%">O.Status</th>
                    <th class="text-center" width="5%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @php
                        $sl = ($orders->currentPage()-1) * $orders->perPage();
                        $sl++;
                    @endphp
                    @foreach($orders as $key=>$order)
                    @php
                        $orderproducts =  App\OrderProduct::where('edit_code',$order->edit_code)->get();
                    @endphp
                        <tr>
                            <td>{{$sl++}}</td>
                            <td>{{ $order->created_at->format('d-m-Y h:i A') }}</td>

                            <td>{{ $order->order_code }}</td>
                            <td>
                                {{ $order->name }} <br>
                                {{ $order->phone }} <br>
                                AD: {{ $order->address }}
                            </td>
                            <td>
                               <table style="width: 100%;">
                                   <tbody>
                                       @foreach(order_products($order->edit_code) as $key=>$orderproduct)
                                         <tr>                                
                                           <td>
                                                 <strong style="font-size: 12px;">{{ $orderproduct->Product->title }}</strong><br />
                                                 <small>
                                                    {!! $orderproduct->variant !!}
                                                 </small>
                                                
                                           </td>
                                           
                                            <td style="font-size: 12px;">
                                               <strong>{{ number_format($orderproduct->quantity) }} x {{ number_format($orderproduct->sell_price) }}</strong>
                                               <div class="w-100 my-1" style="border-bottom: 1px solid black;"></div>
                                               <strong>{{ number_format($orderproduct->sub_total) }}</strong>
                                            </td>
                                         </tr>
                                       @endforeach
                                       <tr>
                                           <td class="text-right">Shipping charge:</td>
                                           <td>{{ number_format($order->shipping_charge) }}</td>
                                       </tr>
                                   </tbody>
                               </table> 
                            </td>
                            <td><strong>{{ number_format($order->total) }}</strong></td>
                            <td><strong>{{ number_format($order->advance) }}</strong></td>
                            <td><strong>{{ number_format($order->total-$order->advance) }}</strong></td>
                            <td>
                                A.M: {{ $order->advance_method }}<br>
                                A/C: {{ $order->ac_no }} <br>
                                Ttx: {{ $order->adv_trans_id }}<br>
                                @if ($order->paymentID)
                                    <small>P.ID: {{ $order->paymentID }}</small>
                                @endif
                                @if ($order->aff_discount > 0)
                                    <hr class="my-1">
                                    Afi.Dis: {{$order->aff_discount}} tk<br>
                                    Name: {{$order->Coupon->User->name}}<br>
                                    Phone: {{$order->Coupon->User->phone}}<br>
                                @endif
                            </td>
                            <td>
                                {{ $order->payment_method }} <br>
                                {{ $order->status }}
                            </td>
                            <td class="text-center">
    <form id="status_form_{{$order->id}}" action="{{ route('admin.order_status_change') }}" method="POST" >
        @csrf
            <input type="hidden" name="order_id" 
            value="{{$order->id}}">
            <select name="order_status" id="order_status" onchange="this.form.submit()" >
                <option 
            @if ($order->order_status=='Pending') selected @endif
                value="Pending">Pending</option>
                <option 
            @if ($order->order_status=='Confirmed') selected @endif
                value="Confirmed">Confirmed</option>
                <option 
            @if ($order->order_status=='Return') selected @endif
                value="Return">Return</option>
                <option 
            @if ($order->order_status=='Delivered') selected @endif
                value="Delivered">Delivered</option>
                <option 
            @if ($order->order_status=='Successed') selected @endif
                value="Successed">Successed</option>
                
                <option 
            @if ($order->order_status=='Refund') selected @endif
                value="Refund">Refund</option>
                <option 
            @if ($order->order_status=='Canceled') selected @endif
                value="Canceled">Canceled</option>
            </select>
    </form>
                                <br>
                                {{ $order->software_sale }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.order_view',$order->id) }}" class="cencel_btn btn btn-info btn-xs" > View details </a>
                                {{-- <a target="blank" href="https://accounts.rainbowgadget.com.bd/manager/sale-from-website?name={{ $order->name }}&phone={{ $order->phone }}&address={{ $order->address }}&order_code={{ $order->order_code }}&branch_id=2" class="cencel_btn btn btn-warning btn-xs mt-2" >Sale</a> --}}
                            </td>

                            
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-right">P.Total =</td>
                        <td>{{ number_format($orders->sum('total')) }}</td>
                        <td>{{ number_format($orders->sum('advance')) }}</td>
                        <td colspan="1">{{ number_format($orders->sum('total')-$orders->sum('advance')) }}</td>
                        <td>{{ number_format($orders->sum('aff_discount')) }}</td>
                    </tr>

                    <tr>
                        <td colspan="5" class="text-right">G.Total =</td>
                        <td>{{ number_format($g_total) }}</td>
                        <td>{{ number_format($g_advance) }}</td>
                        <td colspan="1">{{ number_format($g_total-$g_advance) }}</td>
                        <td>{{ number_format($g_aff_discount) }}</td>
                    </tr>
                </tfoot>
            </table>
            {{$orders->onEachSide(2)->links()}}
        </div>
    </div>
</div>

    
@endsection

@push('js')

@endpush
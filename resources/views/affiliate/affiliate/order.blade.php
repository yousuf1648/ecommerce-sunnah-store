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
            <h4 class="box-title">{{$title}}</h4>
        </div>
        <div class="col-lg-8 col-sm-8 col-md-8 text-right">
            <form action="{{ route('affiliate.affiliate_order_search') }}" method="get">
                <input type="date" name="from" id="" value="{{$from}}">
                To
                <input type="date" name="to" id="" value="{{$to}}">
                
                <select name="order_status" id="order_status" >
                    <option value="">Select One</option>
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
            <table class="table table-hover">
                <thead>
                <tr>
                    <th class="text-center" width="7%">ID</th>
                    <th class="text-center" width="20%">Customer</th>
                    <th class="text-center" width="7%">Status</th>
                    <th class="text-center" width="7%">Coupon</th>
                    <th class="text-center" width="6%">Total</th>
                    <th class="text-center" width="12%">Customer Discount</th>
                    <th class="text-center" width="10%">Your Commission</th>
                    <th class="text-center" width="15%">Date</th>
                </tr>
                </thead>
                <tbody>
                    @php
                        $sl = ($orders->currentPage()-1) * $orders->perPage();
                        $sl++;
                    @endphp
                    @foreach($orders as $key=>$order)
                        <tr>
                            <td class="text-center">{{ $order->order_code }}</td>
                            <td class="text-center">{{ $order->name }}</td>
                            <td class="text-center">{{ $order->order_status }}</td>
                            <td class="text-center">{{ $order->coupon }}</td>
                            <td class="text-center"><strong>{{ number_format($order->total) }}</strong></td>
                            <td class="text-center"><strong>{{ number_format($order->discount,2) }}</strong></td>
                            <td class="text-center"><strong>{{ number_format($order->aff_discount,2) }}</strong></td>
                            <td class="text-center">{{ $order->created_at->format('d-m-Y h:i A') }}</td>
                            
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$orders->onEachSide(2)->links()}}
        </div>
    </div>
</div>

    
@endsection

@push('js')

@endpush
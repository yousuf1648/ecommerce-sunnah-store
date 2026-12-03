@extends('layouts.backend.app')

@section('title','Dashboard')


@push('css')

@endpush

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard
      </h1>
      <ol class="breadcrumb">
        <li class="active">Summary</li>
      </ol>
    </section>

    <section class="content mb-3">
      <div class="row">
        <div class="col-md-3">
          <div class="white-box rounded p-4 shadow-sm mb-4">
            <p class="mb-2" style="color: #787878;">Total Commission Earned</p>
            <p class="mb-0 font-weight-bold">{{ number_format(affi_tcommission(Auth::id()),2) }} BDT</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="white-box rounded p-4 shadow-sm mb-4">
            <p class="mb-2" style="color: #787878;">Total Amount Withdrawn</p>
            <p class="mb-0 font-weight-bold">{{ number_format(affi_tpayment(Auth::id()),2) }} BDT</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="white-box rounded p-4 shadow-sm mb-4">
            <p class="mb-2" style="color: #787878;">Available Balance</p>
            <p class="mb-0 font-weight-bold">{{ number_format(affi_balance(Auth::id()),2) }} BDT</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="white-box rounded p-4 shadow-sm mb-4">
            <p class="mb-2" style="color: #787878;">Commission Pending</p>
            <p class="mb-0 font-weight-bold">{{ number_format(affi_com_painding(Auth::id()),2) }} BDT</p>
          </div>
        </div>

        <div class="col-md-12">
          <div class="white-box rounded p-4 shadow-sm mb-4">
            <p class="mb-2" style="color: #787878;">Referral Coupon</p>
            <div class="table-responsive">
              <table class="table mb-0">
                <thead>
                  <tr>
                    <th class="font-weight-bold">Code</th>
                    <th class="text-center font-weight-bold">Applied</th>
                    <th class="text-center font-weight-bold">Your Commission</th>
                    <th class="text-center font-weight-bold">Customer Discount</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($coupons as $coupon)
                  <tr>
                    <td class="font-weight-bold">
                      <div class="position-relative">
                        <span id="affiliate_link_{{ $coupon->coupon_code }}" onclick="affiliate_link_copy('{{ $coupon->coupon_code }}')" class="text-dark copy_link" data-code="{{ $coupon->coupon_code }}" rel="{{ $coupon->coupon_code }}">{{ $coupon->coupon_code }}</span> <span id="tooltip_content_{{ $coupon->coupon_code }}" class="tooltip_content">Copy link</span>
                      </div>
                    </td>
                    <td class="text-center">
                        @if ($coupon->product_id =='all')
                          ALL Product
                        @else
                          {{ str_limit($coupon->Product->title,15) }}
                        @endif
                    </td>
                    <td class="text-center">
                      {{ $coupon->affiliate_discount }}
                      @if ($coupon->aff_dis_type == 'percent')
                          %
                      @else
                      {{ $coupon->aff_dis_type }}
                      @endif
                    </td>
                    <td class="text-center">{{ $coupon->discount }}
                      @if ($coupon->type == 'percent')
                          %
                      @else
                      {{ $coupon->type }}
                      @endif
                    </td>
                  </tr>
                  @endforeach
                  
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Main content -->
    <section class="content">
      <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
        <li class="nav-item active">
          <a class="nav-link px-4 py-2" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Referral History</a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-4 py-2" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Payments History</a>
        </li>

      </ul>
      <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade active in" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
          <div class="white-box rounded">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th class="text-center font-weight-bold" width="7%">ID</th>
                        <th class="text-center font-weight-bold" width="17%">Customer</th>
                        <th class="text-center font-weight-bold" width="8%">Status</th>
                        <th class="text-center font-weight-bold" width="8%">Coupon</th>
                        <th class="text-center font-weight-bold" width="8%">Total</th>
                        <th class="text-center font-weight-bold" width="12%">Customer Discount</th>
                        <th class="text-center font-weight-bold" width="12%">Your Commission</th>
                        <th class="text-center font-weight-bold" width="15%">Date</th>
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
        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
          <div class="white-box rounded">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="15%" class="text-center">Date</th>    
                            <th width="10%" class="text-right">Amount</th>
                            <th width="10%" class="text-center">Payment method</th>
                            <th width="20%" class="text-center">A/C Info</th>
                            <th width="20%" class="text-center">Comment</th>
                            <th width="8%" class="text-center">Status</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                      @foreach($payments as $key=>$payment)
                          <tr>
                              <td class="text-center">{{$payment->created_at->format('d-m-Y h:i A')}}</td>
                              <td class="text-right">{{number_format($payment->amount,2)}}</td>
                              <td class="text-center">{{$payment->method}}</td>
                              <td class="text-left">
                                @if ($payment->bank_name)
                                    <strong>Bank:</strong> {{$payment->bank_name}} <br>
                                @endif
    
                                @if ($payment->branch)
                                    <strong>Branch:</strong> {{$payment->branch}} <br>
                                @endif
    
                                @if ($payment->account_name)
                                    <strong>A/C Name:</strong> {{$payment->account_name}} <br>
                                @endif
    
                                @if ($payment->account_number)
                                   <strong> A/C No.:</strong> {{$payment->account_number}} <br>
                                @endif
    
                              </td>
                              <td class="text-center">{{$payment->comment}}</td>
                              <td class="text-center">
                                <span class="@if ($payment->status=='Pending')
                                    label label-warning
                                  @elseif ($payment->status=='Success')
                                    label label-success
                                  @else
                                    label label-danger
                                  @endif">
                                    {{$payment->status}}
                                </span>
                              </td>
                              
                          </tr>
                      @endforeach
                      
    
                    </tbody>
                    
                </table>
                {{$payments->onEachSide(2)->links() }}
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /.content -->

@endsection

@push('js')

@endpush
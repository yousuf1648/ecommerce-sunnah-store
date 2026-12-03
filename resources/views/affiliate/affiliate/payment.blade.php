@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@push('css')

@endpush

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-xs-6"> 
            <h4 class="box-title">{{$title}}</h4>
        </div>
        <div class="col-lg-6 col-xs-6 col-md-6 text-right">
            <button data-toggle="modal" data-target="#create" class="btn btn-primary btn-xs">Withdraw Payment</button>
        </div>
        <!-- Create Modal -->
        <div class="modal fade" id="create" role="dialog">
          <div class="modal-dialog">
          
            <!--Create Modal content-->
            <div class="modal-content">
             <form action="{{ route('affiliate.payment.store') }}" method="POST">
                 @csrf

              <div class="modal-header">
                <h4 class="modal-title">Withdraw Payment</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
              <div class="modal-body">

                <div class="form-group row">
                    <label for="SendbKashNo" class="col-md-3 control-label">Method <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <select name="method" required class="form-control" id="payment_method">
                          <option value="" >-- Select Payment Method --</option>
                          <option value="bkash">bkash</option>
                          <option value="Nagad">Nagad</option>
                          <option value="Rocket">Rocket</option>
                          <option value="Bank Transfer">Bank Transfer</option>                          
                        </select>
                    </div>
                </div>

                <div id="bank_trasfer" class="d-none">
                    <div class="form-group row">
                        <label for="AccountNumber" class="col-md-3 control-label">Bank Name <span class="text-danger">*</span></label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="bank_name" name="bank_name">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="AccountNumber" class="col-md-3 control-label">Branch <span class="text-danger">*</span></label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="branch" name="branch">
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label for="AccountNumber" class="col-md-3 control-label">A/C Name <span class="text-danger">*</span></label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="account_name" name="account_name">
                        </div>
                    </div>

                </div>

                <div class="form-group row">
                    <label for="AccountNumber" class="col-md-3 control-label">A/C No. <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input required type="text" class="form-control" id="AccountNumber" name="account_number">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="WithdrawAmount" class="col-md-3 control-label">Amount <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input required type="number" class="form-control" id="amount" min="1" max="{{affi_balance(Auth::id())}}" name="amount">
                    </div>
                </div>


                <div class="form-group row">
                    <label for="password" class="col-md-3 control-label">Password <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input required type="password" class="form-control" id="password" placeholder="" name="password">
                    </div>
                </div>

                <div class="form-group row row">
                    <div class="col-md-3"></div>
                    <div class="col-md-9">
                        <button type="submit" class="btn btn-success btn-md btn_withdraw">Withdraw</button>
                    </div>
                </div>


              </div>

            </form>
            </div>
            
          </div>
        </div> {{-- model end --}}
    </div>
    <!-- /.col-lg-12 -->
</div>

<section class="content mb-3">
    <div class="row">
      <div class="col-md-4">
        <div class="white-box rounded p-4 shadow-sm mb-4">
          <p class="mb-2" style="color: #787878;">Total Commission Earned</p>
          <p class="mb-0 font-weight-bold">{{ number_format(affi_tcommission(Auth::id()),2) }} BDT</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="white-box rounded p-4 shadow-sm mb-4">
          <p class="mb-2" style="color: #787878;">Total Amount Withdrawn</p>
          <p class="mb-0 font-weight-bold">{{ number_format(affi_tpayment(Auth::id()),2) }} BDT</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="white-box rounded p-4 shadow-sm mb-4">
          <p class="mb-2" style="color: #787878;">Available Balance</p>
          <p class="mb-0 font-weight-bold">{{ number_format(affi_balance(Auth::id()),2) }} BDT</p>
        </div>
      </div>

    </div>
</section>

<div class="mb-4">
    <div class="white-box">
        <div class="table-responsive">
            <table class="table table-bordered">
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

    
@endsection

@push('js')

@endpush
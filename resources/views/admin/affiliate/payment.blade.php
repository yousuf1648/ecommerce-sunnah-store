@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@push('css')

@endpush

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-12"> 
            <h4 class="box-title">{{$title}}</h4>
        </div>
    </div>
    <!-- /.col-lg-12 -->
</div>

<div class="mb-4">
    <div class="white-box">
      <div class="text-right">
            <form action="{{ route('admin.payment_search') }}" method="get">
                <input type="date" name="from" value="{{$from}}">
                To
                <input type="date" name="to" value="{{$to}}">
                
                <select name="status">
                    <option value="">Select One</option>
                    <option 
                @if ($status=='Pending') selected @endif
                    value="Pending">Pending</option>

                    <option 
                @if ($status=='Success') selected @endif
                    value="Success">Success</option>
                
                    <option 
                @if ($status=='Cancel') selected @endif
                    value="Cancel">Cancel</option>
                </select>
                
                <select name="orderby">
                    <option 
                @if ($orderby=='asc') selected @endif
                    value="asc">Asc</option>

                    <option 
                @if ($orderby=='desc') selected @endif
                    value="desc">Desc</option>
                </select>
                
                <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div><br>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="15%" class="text-center">Date</th>    
                        <th width="10%" class="text-right">Amount</th>
                        <th width="10%" class="text-center">Payment method</th>
                        <th width="18%" class="text-center">A/C Info</th>
                        <th width="18%" class="text-center">AFM. Info</th>
                        <th width="18%" class="text-center">Comment</th>
                        <th width="11%" class="text-center">Status</th>                        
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
                          <td class="text-center">
                            <a href="{{ route('admin.affiliate_member_details',$payment->user_id) }}" target="_blank" title="{{$payment->User->name}}">{{str_limit($payment->User->name,10)}} / {{$payment->User->phone}}</a> <br>
                            Balance: {{ number_format(affi_balance($payment->user_id),2) }} BDT
                          </td>
                          <td class="text-center">
                            {{$payment->comment}}
                            @if ($payment->employee_id)
                              <br>
                              <small title="{{$payment->Employee->name}}">by: {{str_limit($payment->Employee->name,10)}}</small>
                            @endif
                          </td>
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

                            @if ($payment->status=='Pending')
                                <button type="button" class="btn btn-default btn-xs ml-2" data-toggle="modal" data-target="#edit_{{$key}}" title="Take Action"><i class="fa fa-pencil"></i></button>
                            @endif
                          </td>
                          
                      </tr>

                      <!-- edit Modal -->
                      <div class="modal fade" id="edit_{{$key}}" role="dialog">
                        <div class="modal-dialog">
                        
                          <!--Edit Modal content-->
                          <form action="{{ route('admin.payment.update',$payment->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4 class="modal-title">Confirm Payment</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                              </div>
                              <div class="modal-body">
                                <div class="form-group row">
                                    <div class="col-md-3">
                                      <label for="link">Comment <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-9">
                                      <textarea name="comment" maxlength="500" required class="form-control" rows="3"></textarea>
                                    </div>
                                </div>

                                <div class="form-group row">
                                  <label for="" class="col-md-3 control-label">Status <span class="text-danger">*</span></label>
                                  <div class="col-md-9">
                                      <select name="status" required class="form-control">
                                        <option value="Success">Success</option>
                                        <option value="Cancel">Cancel</option>                         
                                      </select>
                                  </div>
                                </div>

                                <div class="form-group row">
                                  <label for="password" class="col-md-3 control-label">Password <span class="text-danger">*</span></label>
                                  <div class="col-md-9">
                                      <input required type="password" class="form-control" id="password" placeholder="" name="password">
                                  </div>
                                </div>

                              </div>
                              <div class="modal-footer">
                                <button type="submit" class="btn btn-success btn-xs m-t-15 waves-effect">Submit</button>
                              </div>
                            </div>
                          </form>
                          
                        </div>
                      </div> {{-- model end --}}
                  @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    <th class="text-right">Total = </th>
                    <th class="text-right">{{ number_format($t_amount,2) }}</th>
                  </tr>
                </tfoot>
            </table>
            {{$payments->onEachSide(2)->links() }}
        </div>
    </div>
</div>

    
@endsection

@push('js')

@endpush
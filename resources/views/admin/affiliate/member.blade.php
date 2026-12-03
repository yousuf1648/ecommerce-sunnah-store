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
            <h4 class="box-title mb-2">{{$title}}</h4>
            <p class="my-0">Affiliate sign up link: <span id="affiliate_link_c" onclick="affiliate_link_copy('c')" class="text-dark font-weight-bold copy_link" data-code="c" rel="{{ route('affiliate') }}">{{ route('affiliate') }}</span> <span id="tooltip_content_c" class="tooltip_content">Copy link</span></p>
        </div>

    </div>
    <!-- /.col-lg-12 -->
</div>

<div class="mb-4">
    <div class="white-box">
        <div class="text-right">
            <form action="{{ route('admin.affiliate_member_search') }}" method="get">
              <input name="search" type="text" id="search" placeholder="Name / Phone / Email" title="Product code." value="{{$search}}">
              <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div><br>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="4%"class="text-center">SL</th>
                        <th width="15%"class="text-center">Date</th>
                        <th width="15%"class="text-center">Name</th>
                        <th width="10%"class="text-center">Phone</th>
                        <th width="10%"class="text-center">Email</th>
                        <th width="15%">Address</th>
                        <th width="12%"class="text-right">Balance</th>
                        <th width="7%"class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                  @foreach($users as $key=>$user)
                      <tr>
                          <td class="text-center">{{ $key + 1 }}</td>
                          <td class="text-center">{{ $user->created_at->format('d-m-Y h:i a') }}</td>
                          <td class="text-center">{{ $user->name }}</td>
                          <td class="text-center">{{ $user->phone }}</td>
                          <td class="text-center">{{ $user->email }}</td>
                          <td title="{{ $user->address }}">{{ str_limit($user->address,45) }}</td>
                          <td class="text-right">{{ number_format(affi_balance($user->id),2) }} BDT</td>
                          <td class="text-center">
                            <a href="{{ route('admin.affiliate_member_details',$user->id) }}" target="_blank" class="btn btn-xs btn-default">Details</a>
                          </td>

                      </tr>
                  @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="6">Total = </th>
                        <th class="text-right">{{ number_format(total_payment_due(),2) }} BDT</th>
                    </tr>
                </tfoot>
                
            </table>
            {{$users->onEachSide(2)->links()}}
        </div>
    </div>
</div>

    
@endsection

@push('js')

@endpush
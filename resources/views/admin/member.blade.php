@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@push('css')

@endpush

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6"> 
            <h4 class="box-title">{{$title}}</h4>
        </div>
        <div class="col-lg-6 col-sm-6 col-md-6 text-right">
            
        </div>

    </div>
    <!-- /.col-lg-12 -->
</div>

<div class="mb-4">
    <div class="white-box">
        <div class="text-right">
            <form action="{{ route('admin.member_search') }}" method="get">
              <input name="search" type="text" id="search" placeholder="Name / Phone / Email" title="Product code." value="{{$search}}">
              <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div><br>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="5%">SL</th>
                        <th width="25%">Name</th>
                        <th width="15%">Phone</th>
                        <th width="15%">Email</th>
                        <th width="40%">Address</th>
                    </tr>
                </thead>
                <tbody>
                  @foreach($users as $key=>$user)
                      <tr>
                          <td>{{ $key + 1 }}</td>
                          <td>{{ $user->name }}</td>
                          <td>{{ $user->phone }}</td>
                          <td>{{ $user->email }}</td>
                          <td title="{{ $user->address }}">{{ str_limit($user->address,45) }}</td>
                      </tr>
                  @endforeach

                </tbody>
                
            </table>
            {{$users->onEachSide(2)->links()}}
        </div>
    </div>
</div>

    
@endsection

@push('js')

@endpush
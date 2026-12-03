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
            <form action="{{ route('admin.purchase_search') }}" method="get">
                <input type="date" name="from" id="" value="{{$from}}">
                To
                <input type="date" name="to" id="" value="{{$to}}">
                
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
                        <th width="5%" >SL</th>
                        <th width="80%" >Product</th>
                        <th width="15%" >QTY</th>
                    </tr>
                </thead>
                <tbody>
                  @foreach($reports as $key=>$report)
                      <tr>
                          <td>{{ $key + 1 }}</td>
                          <td>
                            {{ $report->variant }}
                          </td>
                          <td>{{ $report->quantity }}</td>
                      </tr>
                  @endforeach

                </tbody>
                
            </table>
        </div>
    </div>
</div>

    
@endsection

@push('js')

@endpush
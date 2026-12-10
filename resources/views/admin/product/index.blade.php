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
            <a class="btn btn-primary btn-xs" href="{{ route('admin.product.create') }}">Product Posting</a>
        </div>
    </div>
    <!-- /.col-lg-12 -->
</div>

<div class="mb-4">
    <div class="white-box">
        <div class="text-right">
            <form action="{{ route('admin.product_search') }}" method="get">
              <input name="search" type="text" id="search" placeholder="Product code / Title" title="Product code." value="{{$search}}">
              <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div><br>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th width="4%">SL</th>
                    <th width="7%">P.Code</th>
                    <th width="18%">Title</th>
                    <th width="7%">S.Price</th>
                    <th width="7%">R.Price</th>
                    <th width="4%">Off %</th>
                    <th width="5%">Availability</th>
                    <th width="5%">Status</th>
                    <th width="14%">Upload By</th>
                    <th width="8%">Create</th>
                    <th class="text-center" width="9%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @php
                        $sl = ($products->currentPage()-1) * $products->perPage();
                        $sl++;
                    @endphp
                    @foreach($products as $key=>$product)
                        <tr>
                            <td>{{$sl++}}</td>
                            <td>{{ $product->product_code }}</td>
                            <td title="{{$product->title}}"><a href="{{ route('product_details',$product->slug) }}" target="_blank">{{ str_limit($product->title,40) }}</a></td>
                            <td>{{ price($product->id)[0] }}</td>
                            <td>{{ price($product->id)[1] }}</td>
                            <td>{{ number_format(price($product->id)[2],2) }}</td>

                            <td>
                                {{ $product->availability }}
                                @if ($product->stock !== null)
                                    <br><small class="{{ $product->stock <= 5 ? 'text-danger' : 'text-muted' }}"><strong>Stock: {{ $product->stock }}</strong></small>
                                @endif
                            </td>
                            <td>{{ $product->status }}</td>
                            <td>{{ $product->User->name }}</td>
                            <td>{{ $product->created_at->format('d-m-Y') }}</td>

                            <td class="text-center">
                                <a href="{{ route('admin.product.edit',$product->id) }}" class=" waves-effect btn btn-warning btn-xs">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                <a href="{{ route('admin.product_pricing',$product->id) }}" class="waves-effect btn btn-success btn-xs" title="Pricing">
                                    <i class="fa fa-money"></i>
                                </a>
                                <a href="{{ route('admin.landing.edit',$product->id) }}" class="waves-effect btn btn-info btn-xs" title="Landing page">
                                    <i class="fa fa-rocket"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
            {{$products->onEachSide(2)->links()}}
        </div>
    </div>
</div>


@endsection

@push('js')

@endpush

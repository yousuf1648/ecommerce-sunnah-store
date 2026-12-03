@extends('layouts.frontend.app')

@section('title')
    {{$title}}
@endsection


@section('meta')
   
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/user-panel.css') }}?v={{ filemtime(public_path('assets/css/user-panel.css')) }}">
@endpush

@section('content')
<section class="after-header p-tb-10">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a>
            </li>
            <li><a href="">Wishlist</a></li>
        </ul>
    </div>
</section>
<section class="p-tb-15">
    <div class="container">
        <div class="content">
            <h1 class="title">Wishlist</h1>
            
            <div class="table-responsive">
                <table class="table table-bordered cart-table bg-white">
                    <thead>
                        <tr>
                            <td class="product-thumbnail rs-none"></td>
                            <td class="product-name">Product</td>
                            <td class="product-price">Price</td>
                            <td class="product-stock-status">Stock Status</td>
                            <td class="product-add-to-cart text-center">
                              Action
                            </td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($wishlists as $key=>$wishlist)
                          <tr>
                              <td class="product-thumbnail rs-none">
                                  <a href="{{ route('product_details',$wishlist->Product->slug) }}"><img src="{{ Storage::disk('public')->url('product/cropped-'.$wishlist->Product->cover_photo) }}" alt="" /></a>
                              </td>
                              <td class="product-name">
                                  <h4><a href="{{ route('product_details',$wishlist->Product->slug) }}">{{ $wishlist->Product->title }}</a></h4>
                              </td>
                              <td class="product-price">{{ number_format($wishlist->Product->sell_price) }}</strong><sup>৳</sup></td>

                              <td class="product-stock-status"><span>{{ $wishlist->Product->availability }}</span></td>
                              <td class="product-add-to-cart">
                                <a href="{{ route('product_details',$wishlist->Product->slug) }}" class="btn btn-primary">Buy now</a>
                                
                                <a href="javascript:void()" onclick="deleteData({{ $wishlist->id }})" class="wishlist-remove"><i class="material-icons">clear</i></a>
                                <form id="delete-form-{{ $wishlist->id }}" action="{{ route('user.wishlist.destroy',$wishlist->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                              </td>
                          </tr>
                        @endforeach
                        
                    </tbody>
                </table>
                
            </div>
            <br>
            {{$wishlists->onEachSide(2)->links()}}

        </div>
    </div>
</section>

@endsection

@push('js')
<script>
    function deleteData(id) {
        if(confirm("Are you sure")) {
            document.getElementById('delete-form-'+id).submit();
        }
    }
</script>

@endpush
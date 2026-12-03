@extends('layouts.frontend.app')

@section('title')
	{{$title}}
@endsection
@section('meta')
   <meta name='subject' content='ecommerce'>
   <meta name='title' content='{{$title}} : {{ config('app.name') }}'>
   <meta name='description' content='@if (isset(website()->meta_tag)) {{website()->meta_tag}} @endif'>
   <meta name='keywords' content='@if (isset(website()->meta_keyword)) {{website()->meta_keyword}} @endif'>
   <meta name='copyright' content='websolutionbd24.com'>
   <meta name='author' content='yousuf1648|websolutionbd24.com'>
@endsection
@push('css')

@endpush

@section('content')
<section class="after-header p-tb-10">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a>
            </li>
            <li><a href="">Shopping Cart</a></li>
        </ul>
    </div>
</section>
<section class="p-tb-15">
    <div class="container">
        <div class="content p-15">
            <form action="{{ route('cart_update') }}" method="post">
                @csrf
                <h1 class="title">Shopping Cart</h1>
                <div class="table-responsive">
                    <table class="table table-bordered cart-table bg-white">
                        <thead>
                            <tr>
                                <td class="text-center rs-none">Image</td>
                                <td class="text-left">Product Name</td>
                                <td class="text-left">Quantity</td>
                                <td class="text-right rs-none">Unit Price</td>
                                <td class="text-right">Total</td>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = 0;
                                $i = 1;
                            @endphp
                            @if(session('cart'))
                            @foreach(session('cart') as $code => $details)
                            @php
                                $total += variant($code)->sale_price * $details['quantity'];
                            @endphp
                                <tr>
                                    <input type="hidden" name="code[]" value="{{$code}}">

                                    <td class="text-center rs-none">
                                        <a href="{{ route('product_details',variant($code)->Product->slug) }}">
                                            <img style="height: 50px;width: auto;"
                                                src="{{ Storage::disk('public')->url('product/cropped-'.variant($code)->Product->cover_photo) }}"
                                                alt='{{ variant($code)->Product->title }}'
                                                title='{{ variant($code)->Product->title }}'
                                                class="img-thumbnail"
                                            />
                                        </a>
                                    </td>
                                    <td class="text-left">
                                        <a href="{{ route('product_details',variant($code)->Product->slug) }}">{{ variant($code)->Product->title }}</a>
                                        <small>
                                            <br>
                                            {!!variant($code)->variant!!}
                                        </small>
                                    </td>
                                    <td class="text-left">
                                        <div class="input-group btn-block" style="max-width: 200px;">
                                            <input name="quantity[]" type="number" value="{{ $details['quantity'] }}" min="1">
                                            <span class="input-group-btn">
                                                <a href="{{ route('cart_remove',$code) }}" class="wishlist-remove"><i class="material-icons">clear</i></a>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-right rs-none">{{ number_format(variant($code)->sale_price) }}৳</td>
                                    <td class="text-right">{{ number_format(variant($code)->sale_price * $details['quantity']) }}৳</td>
                                </tr>

                            @endforeach
                            @endif


                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <table class="table table-bordered bg-white cart-total ws-box">
                            <tbody>
                                <tr>
                                    <td class="text-right"><strong>Sub-Total:</strong></td>
                                    <td class="text-right amount">{{ number_format($total) }}৳</td>
                                </tr>
                                <tr>
                                    <td class="text-right"><strong>Total:</strong></td>
                                    <td class="text-right amount">{{ number_format($total) }}৳</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="buttons">
                    <div class="pull-right rs-none"><a href="{{ route('home') }}" class="btn btn-primary">Continue Shopping</a></div>
                    <div class="pull-right">
                        <button type="submit" class="btn btn-primary" style="margin-right: 2px;">Update</button>
                        <a href="{{ route('checkout') }}" class="btn btn-primary checkout-btn">Confirm Order</a>
                    </div>
                </div>
            </form>

        </div>
    </div>
</section>


@endsection

@push('js')

@endpush

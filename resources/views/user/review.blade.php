@extends('layouts.frontend.app')

@section('title')
	{{$title}}
@endsection

@section('meta')
    @php
      $website = App\Website::select('title','meta_tag','meta_keyword')->first();
    @endphp
    
   <meta name='subject' content='ecommerce's subject'>
   <meta name='title' content='{{$title}} : {{ config('app.name') }}'>
   <meta name='description' content='@if (isset($website->meta_tag)) {{$website->meta_tag}} @endif'>
   <meta name='keywords' content='@if (isset($website->meta_keyword)) {{$website->meta_keyword}} @endif'>
   
   <meta name='copyright' content='websolutionbd24.com'>
   <meta name='author' content='yousuf1648|websolutionbd24.com'>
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
            <li><a href="{{ route('product_details',$product->slug) }}">Product</a></li>
            <li><a href="">Review</a></li>
        </ul>
    </div>
</section>

<section class="">
    <div class="container ac-layout">
        <div class="panel m-auto ws-box p-15">
            <div class="ac-title">
                <a href="{{ route('product_details',$product->slug) }}"><span class="material-icons">arrow_back</span></a>
                <h1>Write Review</h1>
            </div>
            <form action="{{ route('user.review') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{$product->id}}">
                <input type="hidden" name="old_t_str" value="{{$total}}">
                <input type="hidden" name="old_n_riv" value="{{$t_star}}">
                <div class="form-group">
                    <label>Product</label>
                    <div class="b-box">{{$product->title}}</div>
                </div>
                <div class="form-group required">
                    <label>Rating</label>
                    <div id="input-ratting">
                        Bad &nbsp; <input type="radio" name="rating" value="1" /> &nbsp; <input type="radio" name="rating" value="2" /> &nbsp; <input type="radio" name="rating" value="3" /> &nbsp;
                        <input type="radio" name="rating" value="4" /> &nbsp; <input type="radio" name="rating" value="5" checked="" /> Good
                    </div>
                </div>
                <div class="form-group required">
                    <label for="input-text">Your Review</label>
                    <textarea required name="opinion" placeholder="Your Review" class="form-input"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
                <a class="btn st-outline" href="{{ route('product_details',$product->slug) }}">Back</a>
            </form>
        </div>
    </div>
</section>


@endsection

@push('js')

@endpush
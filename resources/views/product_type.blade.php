@extends('layouts.frontend.app')

@section('title')
	{{$title}}
@endsection

@section('meta')    
   <meta name='subject' content='ecommerce's subject'>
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
            <li><a href="">{{$title}}</a></li>
        </ul>
    </div>
</section>
<section class="p-item-page search-page p-tb-15">
    <div class="container">
        <div class="row">
            <div id="content" class="col-md-12 product-listing">
                <div class="top-bar ws-box">
                    <div class="row">
                        <div class="col-sm-12">
                            <label class="page-heading">Search / {{$title}}</label>
                        </div>
                    </div>
                </div>
                <div class="main-content p-items-wrap">
                    @include('layouts.frontend.partial.product')
                </div>
                <div class="bottom-bar">
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            {{$products->onEachSide(2)->links()}}
                        </div>
                        <div class="col-md-6 rs-none text-right">
                            <p>Showing Products {{ $products->firstItem() }} - {{ $products->lastItem() }} of {{ $products->total() }} Result</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('js')

@endpush
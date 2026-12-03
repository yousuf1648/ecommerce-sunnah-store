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
    <div class="container c-intro">
        <ul class="breadcrumb" itemscope="" itemtype="http://schema.org/BreadcrumbList">
            <li><a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a></li>
            @if ($cat->parent_id)
              <li itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem"><a itemtype="http://schema.org/Thing" itemprop="item" href="{{ route('category',$cat->Category->slug) }}"><span itemprop="name">{{$cat->Category->name}}</span></a><meta itemprop="position" content="1"></li>
            @endif
            
            <li itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem"><a itemtype="http://schema.org/Thing" itemprop="item" href=""><span itemprop="name">{{$title}}</span></a><meta itemprop="position" content="2"></li>
        </ul>
        @if ($sub_cat->count()>0)
            <div class="child-list">
                @foreach ($sub_cat as $category)
                  <a href="{{ route('category',$category->slug) }}">{{ $category->name }}</a>
                @endforeach
            </div>  
        @endif      
    </div>
</section>

<section class="p-item-page p-tb-15">
    <div class="container">
        <div class="row">
            <column id="column-left" class="col-sm-3">
                @include('layouts.frontend.partial.filter_sidebar')
            </column>
            <div id="content" class="col-xs-12 col-md-9 product-listing">
                <div class="top-bar ws-box" style="height: 50px;">
                    <div class="row">
                        <div class="col-sm-4 col-xs-2 actions">
                            <button class="tool-btn" id="lc-toggle"><i class="material-icons">filter_list</i> Filter</button>
                            <label class="page-heading m-hide">{{$title}}</label>
                        </div>
                        <div class="col-sm-8 col-xs-10 show-sort">

                        </div>

                    </div>
                </div>
                <div class="main-content p-items-wrap">
                    @include('layouts.frontend.partial.product')
                </div>
                <div class="bottom-bar">
                    <div class="row">
                        <div class="col-md-7 col-sm-12">
                            {{$products->onEachSide(2)->links()}}
                        </div>
                        <div class="col-md-5 rs-none text-right">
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
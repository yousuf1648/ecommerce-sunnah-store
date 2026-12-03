@extends('layouts.frontend.app')

@section('title')
	{{$product->title}}
@endsection

@section('meta')
   <meta name='subject' content='ecommerce's subject'>
   <meta name='title' content='@if (isset($product->title)) {{$product->title}} @endif : {{ config('app.name') }}'>
    <meta name='description' content='@if (isset($product->meta_description)) {{$product->meta_description}} @endif'>
    <meta name='keywords' content='@if (isset($product->meta_keyword)) {{$product->meta_keyword}} @endif'>

    <meta property="og:image:url" content="{{ Storage::disk('public')->url('product/'.$product->cover_photo) }}">
    <meta property="og:title"  content="@if (isset($product->title)) {{$product->title}} @endif : {{ config('app.name') }}" />

    <meta name='copyright' content='websolutionbd24.com'>
    <meta name='author' content='yousuf1648|websolutionbd24.com'>
@endsection

@push('css')
  <link rel="stylesheet" href="{{ asset('css/review.css') }}">

  <script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=6720d2ccd01e2b0012552830&product=sop' async='async'></script>

@endpush

@section('content')
<section class="after-header">
    <div class="container">
        <ul class="breadcrumb" itemscope="" itemtype="http://schema.org/BreadcrumbList">
            <li>
                <a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a>
            </li>
            @if ($product->Category->parent_id)
              <li itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem"><a itemtype="http://schema.org/Thing" itemprop="item" href="{{ route('category',$product->Category->Category->slug) }}"><span itemprop="name">{{$product->Category->Category->name}}</span></a><meta itemprop="position" content="1"></li>
            @endif
            <li itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
                <a itemtype="http://schema.org/Thing" itemprop="item" href="{{ route('category',$product->Category->slug) }}"><span itemprop="name">{{$product->Category->name}}</span></a><meta itemprop="position" content="2" />
            </li>
            <li itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
                <a itemtype="http://schema.org/Thing" itemprop="item" href=""><span itemprop="name">{{ str_limit($product->title,80) }}</span></a>
                <meta itemprop="position" content="3" />
            </li>
        </ul>
    </div>
</section>

<div class="product-details content" itemscope="" itemtype="http://schema.org/Product">
    <meta itemprop="sku" content="30500" />
    @include('layouts.frontend.partial.product_details')
    
    <div class="pd-full">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-12">
                    <div class="navs">
                        <ul class="nav">
                            <li data-area="description">Description</li>
                            <li data-area="write-review">Reviews ({{$reviews->count()}})</li>
                        </ul>
                    </div>
                    <section class="description bg-white m-tb-15" id="description">
                        <div class="section-head">
                            <h2>Description</h2>
                        </div>
                        <div class="full-description" itemprop="description">
                            {!! $product->long_description !!}
                        </div>
                    </section>
                    <section class="review q-n-r-section bg-white m-tb-15" id="write-review">
                        <div class="section-head">
                            <div class="title-n-action">
                                <h2>Reviews ({{$reviews->count()}})</h2>
                                <p class="section-blurb">Get specific details about this product from customers who own it.</p>
                                @if ($reviews->count()>0)
                                    <div class="average-rating">
                                        <span class="count"><b>{{ $product->star }}</b><span> out of 5</span></span>
                                        <span class="rating">
                                            <span class="material-icons">star</span>
                                            <span class="material-icons">star</span>
                                            <span class="material-icons">star</span>
                                            <span class="material-icons">star</span>
                                            <span class="material-icons">star</span>
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="q-action">
                                <a href="{{ route('user.review_form',$product->id) }}" class="btn st-outline">Write a Review</a>
                            </div>
                        </div>
                        <div id="review">
                            @if ($reviews->count()>0)
                                @foreach ($reviews as $review)
                                @if ($review->opinion)
                                    <div class="review-wrap">
                                        <div class="review-author">
                                            <span class="rating">
                                                @for ($i = 0; $i <$review->rating ; $i++)
                                                    <span class="material-icons">star</span>
                                                @endfor
                                            </span>
                                        </div>
                                        <p class="review">
                                            {{$review->opinion}}
                                        </p>
                                        <p class="author">By <span class="name">{{$review->User->name}}</span> on {{$review->created_at->format('d M Y')}}</p>
                                    </div>
                                @endif
                                @endforeach
                            @else
                                <div class="empty-content">
                                    <span class="icon material-icons">assignment</span>
                                    <div class="empty-text">This product has no reviews yet. Be the first one to write a review.</div>
                                </div>

                            @endif
                        </div>
                    </section>

                </div>
                <div class="col-lg-3 col-md-12 c-left">
                    <section class="related-product-list">
                        <h3>Related Product</h3>
                        @foreach ($related_product as $product)
                            <div class="p-s-item">
                                <div class="image-holder">
                                    <a href="{{ route('product_details',$product->slug) }}">
                                        <img src="{{ Storage::disk('public')->url('product/cropped-'.$product->cover_photo) }}" alt='{{$product->title}}' width="80" height="80" />
                                    </a>
                                </div>
                                <div class="caption">
                                    <h4 class="product-name">
                                        <a href="{{ route('product_details',$product->slug) }}">{{$product->title}}</a>
                                    </h4>
                                    <div class="p-item-price price">
                                        @if (price($product->id)[1])
                                         <span class="price-old">{{ number_format(price($product->id)[1]) }}৳</span>
                                        @endif
                                        <span class="price-new">{{ number_format(price($product->id)[0]) }}৳</span>
                                    </div>
                                    <div class="product_btn">
                                        <a href="{{ route('product_details',$product->slug) }}" class="buy_now ac_btn"> Buy Now </a>                             
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script src="{{ asset('js/product_details.js') }}"></script>
<script src="{{ asset('js/image_zoom.js') }}"></script>
@endpush
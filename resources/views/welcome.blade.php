@extends('layouts.frontend.app')

@section('title')
  @if (isset(website()->title)) {{website()->title}} @endif
@stop

@section('meta')

   <meta name='subject' content='ecommerce's subject'>
   <meta name='title' content='@if (isset(website()->title)) {{website()->title}} @endif : {{ config('app.name') }}'>
   <meta name='description' content='@if (isset(website()->meta_tag)) {{website()->meta_tag}} @endif'>
   <meta name='keywords' content='@if (isset(website()->meta_keyword)) {{website()->meta_keyword}} @endif'>

   <meta property="og:image:url" content="{{ asset('images/ravogadget.png') }}">
   <meta property="og:title"  content="@if (isset(website()->title)) {{website()->title}} @endif : {{ config('app.name') }}" />

   <meta name='copyright' content='websolutionbd24.com'>
   <meta name='author' content='yousuf1648|websolutionbd24.com'>
@endsection

@push('css')

@endpush

@section('content')
<div class="content p-b-30">
    <div class="container">
        @include('layouts.frontend.partial.slider')

        <div class="m-home m-cat">
            <h2 class="m-header">FEATURED CATEGORIES</h2>
            <p class="m-blurb">Get Your Desired Product from Top Category!</p>
            <div class="cat-items-wrap">
                @foreach ($top_category as $category)
                    <div class="cat-item">
                        <a href="{{ route('category',$category->slug) }}" class="cat-item-inner">
                            <span class="cat-icon"><img src="{{ Storage::disk('public')->url('category/'.$category->image) }}" alt="{{ $category->name }}" /></span>
                            <div class="cat_content">
                                <p>{{ $category->name }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="m-product p-tb-30" id="module-481">
            <h2 class="m-header text-uppercase">Get your desired product</h2>
            <ul id="tabs">
                <li><a id="tab1" class="active">Featured</a></li>
                <li><a id="tab2">New arrival</a></li>
                <li><a id="tab3">Best selling</a></li>
            </ul>
            <div class="tab-content d-block" id="tab1c">
                <div class="p-items-wrap">
                    @foreach ($feature_product as $key=>$product)
                        <div class="p-item">
                            <div class="p-item-inner">
                                <div class="marks">
                                    @if ($product->availability=="Out of stock")
                                      <span class="mark bg-dark">Stock Out</span>
                                    @else
                                      @if (price($product->id)[2]>0)
                                        <span class="mark">{{ number_format(price($product->id)[2]) }}% OFF</span>
                                      @endif
                                    @endif

                                    @if ($product->condition=="used")
                                        <span class="mark">Used</span>
                                    @endif

                                </div>
                                <div class="p-item-img">
                                    <a href="{{ route('product_details',$product->slug) }}">
                                        @mobile
                                            <img src="{{ Storage::disk('public')->url('product/cropped-'.$product->cover_photo) }}" alt='{{$product->title}}' width="228" height="228" />
                                        @elsemobile
                                            <img src="{{ Storage::disk('public')->url('product/xxsmall-'.$product->cover_photo) }}" alt='{{$product->title}}' width="228" height="228" />
                                        @endmobile
                                    </a>
                                </div>
                                <div class="p-item-details">
                                    <h4 class="p-item-name"><a href="{{ route('product_details',$product->slug) }}" title="{{$product->title}}">{{str_limit($product->title,50)}}</a></h4>
                                    <div class="p-item-price">
                                        @if (price($product->id)[1])
                                         <span class="price-old">৳{{ number_format(price($product->id)[1]) }}</span>
                                        @endif
                                        <span class="price-new">৳{{ number_format(price($product->id)[0]) }}</span>
                                    </div>

                                    <div class="product_btn">
                                        @if (price($product->id)[0])
                                        @if ($product->availability=="Out of stock" )
                                            <a href="{{ route('product_details',$product->slug) }}" class="buy_now stock_out"><i class="material-icons">shopping_cart</i> Buy Now </a>
                                        @else
                                            <a href="{{ route('product_details',$product->slug) }}" class="buy_now"><i class="material-icons">shopping_cart</i> Buy Now </a>
                                        @endif
                                        @endif

                                    </div>


                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
                <div class="text-right"><a href="{{ route('product_type','feature-product') }}" class="btn submit-btn view_more">See all</a></div>

            </div>
            <div class="tab-content d-none" id="tab2c">
                <div class="p-items-wrap">
                    @foreach ($new_product as $key=>$product)
                        <div class="p-item">
                            <div class="p-item-inner">
                                <div class="marks">
                                    @if ($product->availability=="Out of stock")
                                    <span class="mark bg-dark">Stock Out</span>
                                    @else
                                    @if (price($product->id)[2]>0)
                                        <span class="mark">{{ number_format(price($product->id)[2]) }}% OFF</span>
                                    @endif
                                    @endif

                                    @if ($product->condition=="used")
                                        <span class="mark">Used</span>
                                    @endif

                                </div>
                                <div class="p-item-img">
                                    <a href="{{ route('product_details',$product->slug) }}">
                                        @mobile
                                            <img src="{{ Storage::disk('public')->url('product/cropped-'.$product->cover_photo) }}" alt='{{$product->title}}' width="228" height="228" />
                                        @elsemobile
                                            <img src="{{ Storage::disk('public')->url('product/xxsmall-'.$product->cover_photo) }}" alt='{{$product->title}}' width="228" height="228" />
                                        @endmobile
                                    </a>
                                </div>
                                <div class="p-item-details">
                                    <h4 class="p-item-name"><a href="{{ route('product_details',$product->slug) }}" title="{{$product->title}}">{{str_limit($product->title,50)}}</a></h4>
                                    <div class="p-item-price">
                                        @if (price($product->id)[1])
                                         <span class="price-old">৳{{ number_format(price($product->id)[1]) }}</span>
                                        @endif
                                        <span class="price-new">৳{{ number_format(price($product->id)[0]) }}</span>
                                    </div>

                                    <div class="product_btn">
                                        @if (price($product->id)[0])
                                        @if ($product->availability=="Out of stock" )
                                            <a href="{{ route('product_details',$product->slug) }}" class="buy_now stock_out"><i class="material-icons">shopping_cart</i> Buy Now </a>
                                        @else
                                            <a href="{{ route('product_details',$product->slug) }}" class="buy_now"><i class="material-icons">shopping_cart</i> Buy Now </a>
                                        @endif
                                        @endif
                                    </div>


                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
                <div class="text-right"><a href="{{ route('product_type','new-product') }}" class="btn submit-btn view_more">See all</a></div>

            </div>
            <div class="tab-content d-none" id="tab3c">
                <div class="p-items-wrap">
                    @foreach ($bestselling_product as $key=>$product)
                        <div class="p-item">
                            <div class="p-item-inner">
                                <div class="marks">
                                    @if ($product->availability=="Out of stock")
                                        <span class="mark bg-dark">Stock Out</span>
                                    @else
                                        @if (price($product->id)[2]>0)
                                        <span class="mark">{{ number_format(price($product->id)[2]) }}% OFF</span>
                                        @endif
                                    @endif

                                    @if ($product->condition=="used")
                                        <span class="mark">Used</span>
                                    @endif

                                </div>
                                <div class="p-item-img">
                                    <a href="{{ route('product_details',$product->slug) }}">
                                        @mobile
                                            <img src="{{ Storage::disk('public')->url('product/cropped-'.$product->cover_photo) }}" alt='{{$product->title}}' width="228" height="228" />
                                        @elsemobile
                                            <img src="{{ Storage::disk('public')->url('product/xxsmall-'.$product->cover_photo) }}" alt='{{$product->title}}' width="228" height="228" />
                                        @endmobile
                                    </a>
                                </div>
                                <div class="p-item-details">
                                    <h4 class="p-item-name"><a href="{{ route('product_details',$product->slug) }}" title="{{$product->title}}">{{str_limit($product->title,50)}}</a></h4>
                                    <div class="p-item-price">
                                        @if (price($product->id)[1])
                                         <span class="price-old">৳{{ number_format(price($product->id)[1]) }}</span>
                                        @endif
                                        <span class="price-new">৳{{ number_format(price($product->id)[0]) }}</span>
                                    </div>

                                    <div class="product_btn">
                                        @if (price($product->id)[0])
                                        @if ($product->availability=="Out of stock" )
                                            <a href="{{ route('product_details',$product->slug) }}" class="buy_now stock_out"><i class="material-icons">shopping_cart</i> Buy Now </a>
                                        @else
                                            <a href="{{ route('product_details',$product->slug) }}" class="buy_now"><i class="material-icons">shopping_cart</i> Buy Now </a>
                                        @endif
                                        @endif
                                    </div>


                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
                <div class="text-right"><a href="{{ route('product_type','best-seller-product') }}" class="btn submit-btn view_more">See all</a></div>

            </div>


        </div>

        @foreach ($home_category as $hcategory)
        <div class="m-product m-home p-b-30">
            <div class="m-b-20 heading-container">
                <h2 class="m-header text-uppercase h_cat_head">{{$hcategory->name}}</h2>
            </div>

            <div class="p-items-wrap">
                @foreach (category_tproducts_get($hcategory->id) as $key=>$product)
                    <div class="p-item">
                        <div class="p-item-inner">
                            <div class="marks">
                                @if ($product->availability=="Out of stock")
                                    <span class="mark bg-dark">Stock Out</span>
                                @else
                                    @if (price($product->id)[2]>0)
                                    <span class="mark">{{ number_format(price($product->id)[2]) }}% OFF</span>
                                    @endif
                                @endif

                                @if ($product->condition=="used")
                                    <span class="mark">Used</span>
                                @endif

                            </div>
                            <div class="p-item-img">
                                <a href="{{ route('product_details',$product->slug) }}">
                                    @mobile
                                        <img src="{{ Storage::disk('public')->url('product/cropped-'.$product->cover_photo) }}" alt='{{$product->title}}' width="228" height="228" />
                                    @elsemobile
                                        <img src="{{ Storage::disk('public')->url('product/xxsmall-'.$product->cover_photo) }}" alt='{{$product->title}}' width="228" height="228" />
                                    @endmobile
                                </a>
                            </div>
                            <div class="p-item-details">
                                <h4 class="p-item-name"><a href="{{ route('product_details',$product->slug) }}" title="{{$product->title}}">{{str_limit($product->title,50)}}</a></h4>
                                <div class="p-item-price">
                                    @if (price($product->id)[1])
                                     <span class="price-old">৳{{ number_format(price($product->id)[1]) }}</span>
                                    @endif
                                    <span class="price-new">৳{{ number_format(price($product->id)[0]) }}</span>
                                </div>

                                <div class="product_btn">
                                    @if (price($product->id)[0])
                                    @if ($product->availability=="Out of stock" )
                                        <a href="{{ route('product_details',$product->slug) }}" class="buy_now stock_out"><i class="material-icons">shopping_cart</i> Buy Now </a>
                                    @else
                                        <a href="{{ route('product_details',$product->slug) }}" class="buy_now"><i class="material-icons">shopping_cart</i> Buy Now </a>
                                    @endif
                                    @endif
                                </div>


                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
            <div class="text-right"><a href="{{ route('category',$hcategory->slug) }}" class="btn submit-btn view_more">See all</a></div>

        </div>
        @endforeach

        <div class="m-product m-home p-b-30">
            <div class="m-b-20 heading-container">
                <h2 class="m-header text-uppercase h_cat_head">Top Brands</h2>
            </div>

            <div class="chooseBrand_card_wrapper__Il6RH">
                @foreach ($brands as $brand)
                <div>
                    <a href="{{ route('brand',$brand->slug) }}">
                        <div class="brand_brand_wrapper__jtfUG">
                            <div>
                                <img src="{{ Storage::disk('public')->url('brand/'.$brand->image) }}" alt="{{$brand->name}}" />
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach

            </div>

            <div class="text-right"><a href="{{ route('all_brand') }}" class="btn submit-btn view_more">See all</a></div>


        </div>


    </div>
</div>
@endsection

@push('js')

@endpush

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
  <link rel="stylesheet" href="{{ asset('assets/css/product-details.css') }}?v={{ filemtime(public_path('assets/css/product-details.css')) }}">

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
                            <li class="active" data-area="description">Description</li>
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
                                        <a href="{{ route('product_details',$product->slug) }}" class="buy_now ac_btn"> এখনই কিনুন </a>                             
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
<script>
function ffSelectThumb(el) {
    jQuery('.ff-pd-thumb').removeClass('active');
    jQuery(el).addClass('active');
}

function ffSlideGallery(dir) {
    var $slides = jQuery('.ff-pd-img-holder .product-img--main');
    if ($slides.length <= 1) return;
    var currentIdx = $slides.index($slides.filter('.active'));
    if (currentIdx < 0) currentIdx = 0;
    var nextIdx = (currentIdx + dir + $slides.length) % $slides.length;
    product_image(nextIdx);
    var $thumbs = jQuery('.ff-pd-thumb');
    $thumbs.removeClass('active').eq(nextIdx).addClass('active');
}

function ffParseMoney(str) {
    if (!str) return 0;
    return parseFloat(String(str).replace(/[^0-9.]/g, '')) || 0;
}

function ffUpdateSubtotal() {
    var unitPrice = ffParseMoney(jQuery('#sell_price').text());
    var oldPrice = ffParseMoney(jQuery('#old_price').text());
    var qty = parseInt(jQuery('#input-quantity').val(), 10) || 1;
    var subtotal = Math.round(unitPrice * qty);
    jQuery('#ff-subtotal-price').text('৳' + subtotal.toLocaleString());

    if (oldPrice > unitPrice && unitPrice > 0) {
        var save = Math.round((oldPrice - unitPrice) * qty);
        jQuery('#ff-save-badge').text('Save ৳' + save.toLocaleString()).removeClass('d-none');
    } else {
        jQuery('#ff-save-badge').addClass('d-none');
    }
}

jQuery(document).ready(function($) {
    // Variant pill click -> sync hidden select and trigger AJAX price check
    $(document).on('click', '.ff-variant-pill', function() {
        var $btn = $(this);
        var group = $btn.data('group');
        var val = $btn.data('value');
        $('.ff-variant-pill[data-group="' + group + '"]').removeClass('active');
        $btn.addClass('active');
        var $sel = $('select.varient[data-group="' + group + '"]');
        $sel.val(val).trigger('change');
    });

    // Update subtotal when quantity buttons are clicked or price changes via AJAX
    $(document).on('click', '.ff-qty-stepper .ctl', function() {
        setTimeout(ffUpdateSubtotal, 30);
    });

    var priceTarget = document.getElementById('sell_price');
    if (priceTarget && window.MutationObserver) {
        new MutationObserver(ffUpdateSubtotal).observe(priceTarget, { childList: true, characterData: true, subtree: true });
    }

    // Add to cart via AJAX (Buy Now still submits normally and goes to checkout)
    $(document).on('click', '.dtails_cart', function(e) {
        e.preventDefault();
        var $btn = $(this);
        if ($btn.data('busy')) return;

        var $form = $btn.closest('form');
        var $label = $btn.find('span');
        var original = $label.text();
        var data = $form.serializeArray();
        data.push({ name: 'submit', value: 'add_to_cart' });

        $btn.data('busy', true).css('opacity', '.7');
        $label.text('যোগ হচ্ছে...');
        $('#message').empty();

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $.param(data),
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).done(function(res) {
            $('.ff-cart-count-pill').text(res.count);
            $('#cart .label').text(res.count + ' Items');
            $('#cart .counter').text('৳' + res.total);

            var wasOpen = $('#m-cart').hasClass('open');
            $('#m-cart').replaceWith(res.mini_cart);
            if (wasOpen) $('#m-cart').addClass('open');

            $label.text('কার্টে যোগ হয়েছে ✓');
            setTimeout(function() { $label.text(original); }, 1800);
            if (window.ffToast) window.ffToast('success', res.message);
        }).fail(function(xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'কার্টে যোগ করা যায়নি, আবার চেষ্টা করুন।';
            if (window.ffToast) window.ffToast('error', msg);
            $label.text(original);
        }).always(function() {
            $btn.data('busy', false).css('opacity', '');
        });
    });

    // Description / Reviews tab click
    $('.pd-full .navs .nav li').on('click', function() {
        var area = $(this).data('area');
        $('.pd-full .navs .nav li').removeClass('active');
        $(this).addClass('active');
        var $target = $('#' + area);
        if ($target.length) {
            $('html, body').animate({ scrollTop: $target.offset().top - 110 }, 300);
        }
    });
});
</script>
@endpush
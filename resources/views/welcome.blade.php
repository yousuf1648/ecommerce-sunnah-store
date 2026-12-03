@extends('layouts.frontend.app')

@section('title')
    @if (isset(website()->title)) {{ website()->title }} @else {{ config('app.name') }} @endif
@stop

@section('meta')
    <meta name="subject" content="ecommerce">
    <meta name="title" content="@if (isset(website()->title)) {{ website()->title }} @endif : {{ config('app.name') }}">
    <meta name="description" content="@if (isset(website()->meta_tag)) {{ website()->meta_tag }} @endif">
    <meta name="keywords" content="@if (isset(website()->meta_keyword)) {{ website()->meta_keyword }} @endif">

    @if (isset(website()->logo))
        <meta property="og:image" content="{{ url(Storage::disk('public')->url('logo/'.website()->logo)) }}">
    @endif
    <meta property="og:title" content="@if (isset(website()->title)) {{ website()->title }} @endif : {{ config('app.name') }}" />
@endsection

@section('content')
<div class="content p-b-30">
    <div class="container">
        {{-- Hero Slider + Promo Banners --}}
        @include('layouts.frontend.partial.slider')

        {{-- Shop by Category --}}
        @if ($top_category->count() > 0)
        <section class="ff-section m-cat">
            <div class="ff-section-header">
                <div>
                    <h2 class="ff-section-title">Shop by Category</h2>
                    <p class="ff-section-subtitle">Explore pure &amp; natural products from our top categories</p>
                </div>
                <a href="{{ route('product_type', 'all') }}" class="ff-view-all-link">
                    View Shop <i class="material-icons" style="font-size:16px;">arrow_forward</i>
                </a>
            </div>
            <div class="cat-items-wrap">
                @foreach ($top_category as $category)
                    <div class="cat-item">
                        <a href="{{ route('category', $category->slug) }}" class="cat-item-inner">
                            <span class="cat-icon">
                                <img src="{{ Storage::disk('public')->url('category/'.$category->image) }}" alt="{{ $category->name }}" />
                            </span>
                            <div class="cat_content">
                                <p>{{ $category->name }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Featured Products Only (Updated-wise, 20 items) --}}
        <section class="ff-section" id="module-481">
            <div class="ff-section-header">
                <div>
                    <h2 class="ff-section-title">Featured Products</h2>
                    <p class="ff-section-subtitle">Handpicked organic &amp; pure essentials at the best price</p>
                </div>
            </div>

            <div class="p-items-wrap">
                @include('layouts.frontend.partial.product', ['products' => $feature_product])
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('product_type', 'all') }}" class="ff-view-all-link" style="padding: 10px 26px; font-size: 14px;">
                    View more <i class="material-icons" style="font-size:16px;">arrow_forward</i>
                </a>
            </div>
        </section>
    </div>

    {{-- Brand Value Proposition (ORGANIC • PURE • HEALTHY) --}}
    <section class="ff-trust-section">
        <div class="container">
            <div class="text-center">
                <span class="ff-pill-tag">ORGANIC • PURE • HEALTHY</span>
                <h2 class="ff-section-title">Trusted for Purity, Chosen for Quality</h2>
                <p class="ff-section-subtitle">Why thousands of families trust {{ isset(website()->title) ? website()->title : config('app.name') }} for daily essentials</p>
            </div>
            <div class="ff-trust-grid">
                <div class="ff-trust-card">
                    <div class="ff-trust-icon"><i class="material-icons">verified</i></div>
                    <div>
                        <h4>100% Pure &amp; Natural</h4>
                        <p>Directly sourced and carefully checked for authentic quality with zero adulteration.</p>
                    </div>
                </div>
                <div class="ff-trust-card">
                    <div class="ff-trust-icon"><i class="material-icons">health_and_safety</i></div>
                    <div>
                        <h4>Hygienic Packaging</h4>
                        <p>Sealed in food-grade containers to lock in natural aroma, taste, and nutrition.</p>
                    </div>
                </div>
                <div class="ff-trust-card">
                    <div class="ff-trust-icon"><i class="material-icons">sell</i></div>
                    <div>
                        <h4>Fair &amp; Honest Pricing</h4>
                        <p>Best value for pure organic food without unnecessary middleman markups.</p>
                    </div>
                </div>
                <div class="ff-trust-card">
                    <div class="ff-trust-icon"><i class="material-icons">eco</i></div>
                    <div>
                        <h4>Farm-Fresh Harvest</h4>
                        <p>Small-batch sourcing ensures every jar and pack arrives fresh at your doorstep.</p>
                    </div>
                </div>
                <div class="ff-trust-card">
                    <div class="ff-trust-icon"><i class="material-icons">local_shipping</i></div>
                    <div>
                        <h4>Fast Nationwide Delivery</h4>
                        <p>Quick, reliable cash-on-delivery and online payment across Bangladesh.</p>
                    </div>
                </div>
                <div class="ff-trust-card">
                    <div class="ff-trust-icon"><i class="material-icons">support_agent</i></div>
                    <div>
                        <h4>Dedicated Support</h4>
                        <p>Friendly customer care ready to help with your orders and product questions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Dynamic Customer Reviews --}}
    @if (isset($reviews) && $reviews->count() > 0)
    <div class="container">
        <section class="ff-section">
            <div class="ff-section-header">
                <div>
                    <h2 class="ff-section-title">আমাদের গ্রাহকদের অভিজ্ঞতা</h2>
                    <p class="ff-section-subtitle">Real feedback from verified customers</p>
                </div>
            </div>
            <div class="ff-reviews-grid">
                @foreach ($reviews as $review)
                    <div class="ff-review-card">
                        <div>
                            <div class="ff-review-stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="material-icons">{{ $i <= (int) $review->rating ? 'star' : 'star_border' }}</i>
                                @endfor
                            </div>
                            <p class="ff-review-text">"{{ str_limit($review->opinion, 160) }}"</p>
                        </div>
                        <div class="ff-review-author">
                            <div class="ff-review-avatar">
                                {{ strtoupper(substr(optional($review->User)->name ?? 'C', 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:700;font-size:13.5px;">{{ optional($review->User)->name ?? 'Verified Customer' }}</div>
                                @if ($review->Product)
                                    <a href="{{ route('product_details', $review->Product->slug) }}" style="font-size:12px;color:var(--ff-text-muted);">
                                        {{ str_limit($review->Product->title, 35) }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
    @endif

    {{-- Dynamic YouTube Video Gallery --}}
    @if (isset($videos) && $videos->count() > 0)
    <div class="container">
        <section class="ff-section ff-video-gallery-section">
            <div class="ff-section-header">
                <div>
                    <h2 class="ff-section-title">ভিডিও গ্যালারি</h2>
                    <p class="ff-section-subtitle">Watch our latest product stories &amp; farm-to-table videos</p>
                </div>
            </div>
            <div class="ff-video-grid ff-video-grid-home">
                @foreach ($videos as $video)
                    <div class="ff-video-card">
                        <div class="ff-video-embed">
                            <iframe
                                src="https://www.youtube.com/embed/{{ $video->youtube_id }}"
                                title="{{ $video->title ?: 'Video' }}"
                                loading="lazy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        </div>
                        @if ($video->title)
                            <div class="ff-video-title">{{ $video->title }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="text-center" style="margin-top: 20px;">
                <a href="{{ route('video_gallery') }}" class="ff-view-all-link" style="display: inline-flex;">
                    View More <i class="material-icons" style="font-size:16px;">arrow_forward</i>
                </a>
            </div>
        </section>
    </div>
    @endif
</div>
@endsection

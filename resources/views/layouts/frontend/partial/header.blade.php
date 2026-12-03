@php
    $site = website();
    $cartItems = session('cart', []);
    $cartCount = count($cartItems);
    $cartTotal = 0;
    foreach ($cartItems as $code => $details) {
        $v = variant($code);
        if ($v) {
            $cartTotal += $v->sale_price * $details['quantity'];
        }
    }
    $siteTitle = isset($site->title) ? $site->title : config('app.name', 'Sunnah Store');
    $cleanPhone = isset($site->phone) ? preg_replace('/[^0-9]/', '', $site->phone) : '';
    $waPhone = $cleanPhone ? (substr($cleanPhone, 0, 2) === '88' ? $cleanPhone : '88' . $cleanPhone) : '';
@endphp

<header id="header">
    <div class="top-promo-strip">
        <div class="container">
            <span>🌿 {{ $siteTitle }} — 100% Pure, Natural &amp; Organic Food | Hotline: <a href="tel:{{ $site->phone ?? '' }}">{{ $site->phone ?? '' }}</a></span>
        </div>
    </div>

    <div class="top">
        <div class="container">
            <div class="header-flex">
                <div class="ht-item logo">
                    <div class="mbl-nav-top h-desk">
                        <div id="nav-toggler" aria-label="Open menu">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>

                    <a class="brand" href="{{ route('home') }}">
                        @if(isset($site->logo) && $site->logo)
                            <img src="{{ Storage::disk('public')->url('logo/'.$site->logo) }}" title="{{ $siteTitle }}" alt="{{ $siteTitle }}" />
                        @else
                            <span style="font-size:20px;font-weight:800;color:var(--ff-primary);">{{ $siteTitle }}</span>
                        @endif
                    </a>

                    <nav class="ff-primary-nav ff-desktop-only">
                        <a href="{{ route('home') }}" class="{{ Request::is('/') ? 'active' : '' }}">Home</a>
                        <a href="{{ route('product_type', 'all') }}" class="{{ Request::is('type/all') ? 'active' : '' }}">Shop</a>
                        <a href="{{ route('product_type', 'offer-product') }}" class="{{ Request::is('type/offer-product') ? 'active' : '' }}">
                            Offers <span class="ff-badge-new">NEW</span>
                        </a>
                        <a href="{{ route('contact') }}" class="{{ Request::is('contact') ? 'active' : '' }}">Contact</a>
                    </nav>

                    <div class="mbl-right h-desk">
                        <div class="ff-action-btn mc-toggler" style="padding:4px 6px;">
                            <i class="material-icons">shopping_basket</i>
                            <span class="ff-cart-count-pill">{{ $cartCount }}</span>
                        </div>
                    </div>
                </div>

                <div class="ht-item search" id="search">
                    <input type="hidden" id="token" value="{{ csrf_token() }}">
                    <form id="search_form" action="{{ route('search') }}" method="GET">
                        <input type="text" id="search_in" name="search" value="{{ request('search') }}" placeholder="Search organic products..." autocomplete="off" />
                        <button type="submit" aria-label="Search"><i class="material-icons">search</i></button>
                    </form>
                    <div style="position: relative;">
                        <div id="search_data" class="search_data"></div>
                    </div>
                </div>

                <div class="ht-item q-actions">
                    <a href="javascript:void(0)" class="ff-action-btn mc-toggler" title="Cart">
                        <i class="material-icons">shopping_basket</i>
                        <span>Cart</span>
                        <span class="ff-cart-count-pill">{{ $cartCount }}</span>
                    </a>

                    <a href="{{ Auth::check() ? route('user.my_order') : route('login') }}" class="ff-action-btn" title="Track Order">
                        <i class="material-icons">local_shipping</i>
                        <span>Track Order</span>
                    </a>

                    @auth
                        <a href="{{ route('login') }}" class="ff-action-btn ff-signin-btn">
                            <i class="material-icons">person</i>
                            <span>{{ str_limit(Auth::user()->name, 8) }}</span>
                        </a>
                        <a href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="ff-action-btn" title="Logout" style="padding: 7px 8px;">
                            <i class="material-icons">logout</i>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="ff-action-btn ff-signin-btn">
                            <i class="material-icons">person</i>
                            <span>Sign In</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar" id="main-nav">
        <div class="container">
            @include('layouts.frontend.partial.category')
        </div>
    </nav>
</header>

<!-- Sticky Floating Cart Pill (Desktop) -->
<div class="f-btn mc-toggler" id="cart">
    <i class="material-icons">shopping_basket</i>
    <div class="label">{{ $cartCount }} Items</div>
    <span class="counter">৳{{ number_format($cartTotal) }}</span>
</div>

<!-- Mobile Slide-Out Menu Drawer -->
<div class="ff-mobile-drawer-backdrop" id="ff-mobile-drawer-backdrop"></div>
<aside class="ff-mobile-drawer" id="ff-mobile-drawer">
    <div class="ff-mobile-drawer-header">
        <h5>{{ $siteTitle }}</h5>
        <button type="button" class="ff-mobile-drawer-close" id="ff-mobile-drawer-close" aria-label="Close menu">
            <i class="material-icons">close</i>
        </button>
    </div>
    <div class="ff-mobile-drawer-body">
        <ul>
            <li><a href="{{ route('home') }}"><span>Home</span><i class="material-icons">chevron_right</i></a></li>
            <li><a href="{{ route('product_type', 'all') }}"><span>All Shop</span><i class="material-icons">chevron_right</i></a></li>
            <li><a href="{{ route('product_type', 'offer-product') }}"><span>Special Offers</span><span class="ff-badge-new">NEW</span></a></li>
            @foreach (main_category() as $cat)
                <li>
                    <a href="{{ route('category', $cat->slug) }}">
                        <span>{{ $cat->name }}</span>
                        <i class="material-icons">chevron_right</i>
                    </a>
                </li>
            @endforeach
            <li><a href="{{ route('all_brand') }}"><span>Brands</span><i class="material-icons">chevron_right</i></a></li>
            <li><a href="{{ route('contact') }}"><span>Contact Us</span><i class="material-icons">chevron_right</i></a></li>
        </ul>
    </div>
</aside>

<!-- Mobile Fixed Bottom Navigation -->
<nav class="ff-mobile-bottom-nav">
    <div class="ff-mobile-bottom-nav-inner">
        <a href="{{ route('home') }}" class="{{ Request::is('/') ? 'active' : '' }}">
            <i class="material-icons">home</i>
            <span>Home</span>
        </a>
        <a href="javascript:void(0)" class="ff-drawer-trigger">
            <i class="material-icons">grid_view</i>
            <span>Categories</span>
        </a>
        <a href="{{ route('product_type', 'offer-product') }}" class="{{ Request::is('type/offer-product') ? 'active' : '' }}">
            <i class="material-icons">local_offer</i>
            <span>Offers</span>
        </a>
        <a href="{{ Auth::check() ? route('user.my_order') : route('login') }}">
            <i class="material-icons">local_shipping</i>
            <span>Track</span>
        </a>
        <a href="{{ route('login') }}">
            <i class="material-icons">person</i>
            <span>{{ Auth::check() ? 'Profile' : 'Sign In' }}</span>
        </a>
    </div>
</nav>

@include('layouts.frontend.partial.cart')

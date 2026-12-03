<header id="header">
    <div class="top">
        <div class="container">
            <div class="ht-item logo">
                <div class="mbl-nav-top h-desk">
                    <div id="nav-toggler">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <a class="brand" href="{{ route('home') }}"><img src="{{ Storage::disk('public')->url('logo/'.website()->logo) }}" title="Modex" width="144" height="164" alt="Modex" /></a>
                <div class="mbl-right h-desk">
                    <div class="ac search-toggler"><i class="material-icons">search</i></div>
                    <div class="ac mc-toggler"><i class="material-icons">shopping_basket</i><span class="counter" data-count="@if (session('cart')) {{count(session('cart'))}} @else 0 @endif">@if (session('cart')) {{count(session('cart'))}} @else 0 @endif</span></div>
                </div>
            </div>
            <div class="ht-item search" id="search">
                <input type="hidden" id="token" value="{{ csrf_token() }}">
                <input type="text" id="search_in" name="search" placeholder="Search" autocomplete="off" />
                <button class="material-icons">search</button>
                <div style="position: relative;">
                    <div id="search_data" class="search_data"></div>
                </div>
            </div>

            <div class="ht-item q-actions">
                <a href="{{ route('home') }}" class="ac h-desk h-offer-icon">
                    <div class="ic"><i class="material-icons">home</i></div>
                    <div class="ac-content">
                        <h5>Home</h5>
                    </div>
                </a>

                <a href="tel:01957995131" class="ac h-offer-icon">
                    <div class="ic"><i class="material-icons blink">phone_in_talk</i></div>
                    <div class="ac-content">
                        <h5>01957995131</h5>
                        <p>Hotline</p>
                    </div>
                </a>
                <a href="{{ route('product_type','offer-product') }}" class="ac h-offer-icon">
                    <div class="ic"><i class="material-icons">flash_on</i></div>
                    <div class="ac-content">
                        <h5>Offers</h5>
                        <p>Special Deals</p>
                    </div>
                </a>
                <div class="ac cmpr-toggler h-desk">
                    <a target="_blank" href="https://wa.me/1957995131">
                        <div class="ic" style="margin-left: 9px;float: none;"><span class="icon-sprite whatsapp" style="margin-top: 0px;"><img src="{{ asset('images/whatsapp.gif') }}" alt=""></span></div>
                        <div class="ac-content">
                            <h5 class="text">WhatsApp</h5>
                        </div>
                    </a>
                </div>
                <div class="ac">
                    @auth
                        <a class="ic" href="{{ route('login') }}"><i class="material-icons">person</i></a>
                        <div class="ac-content">
                            <a href="{{ route('login') }}">
                                <h5> Hi, {{ str_limit(Auth::user()->name,5) }}</h5>
                            </a>
                            <p><a href="{{ route('login') }}">Profile</a> or <a href="javascript:void()" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></p>
                        </div>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @else
                        <a class="ic" href="{{ route('login') }}"><i class="material-icons">person</i></a>
                        <div class="ac-content">
                            <a href="{{ route('login') }}">
                                <h5>Account</h5>
                            </a>
                            <p><a href="{{ route('register') }}">Register</a> or <a href="{{ route('login') }}">Login</a></p>
                        </div>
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
<div class="f-btn mc-toggler" id="cart">
    <i class="material-icons">shopping_basket</i>
    <div class="label">Cart</div>
    <span class="counter">@if (session('cart')) {{count(session('cart'))}} @else 0 @endif</span>
</div>

@include('layouts.frontend.partial.cart')

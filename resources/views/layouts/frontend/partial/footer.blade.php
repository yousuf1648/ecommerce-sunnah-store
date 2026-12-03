@php
    $site = website();
    $siteTitle = isset($site->title) ? $site->title : config('app.name', 'Ecommerce');
    $policys = App\Policy::select('name', 'slug')->limit(10)->get();
@endphp

<footer class="ff-footer">
    <div class="container">
        <div class="main-footer">
            <div class="footer-block">
                <h4>{{ $siteTitle }}</h4>
                <p>{!! $site->description ?? '' !!}</p>
            </div>

            <div class="footer-block">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('product_type', 'all') }}">Shop</a></li>
                    <li><a href="{{ route('product_type', 'offer-product') }}">Special Offers</a></li>
                    <li><a href="{{ route('all_brand') }}">Brands</a></li>
                    <li><a href="{{ Auth::check() ? route('user.my_order') : route('login') }}">Order Tracking</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-block">
                <h4>Support &amp; Policies</h4>
                <ul>
                    @foreach ($policys as $policy)
                        <li><a href="{{ route('policy', $policy->slug) }}">{{ $policy->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="footer-block">
                <h4>Contact Information</h4>
                @if (isset($site->address) && $site->address)
                    <p><b>Address:</b> {{ $site->address }}</p>
                @endif
                @if (isset($site->phone) && $site->phone)
                    <p><b>Phone:</b> <a href="tel:{{ $site->phone }}">{!! $site->phone !!}</a></p>
                @endif
                @if (isset($site->email) && $site->email)
                    <p><b>Email:</b> <a href="mailto:{{ $site->email }}">{{ $site->email }}</a></p>
                @endif

                <div class="social-links">
                    <a href="{{ isset($site->link) && $site->link ? $site->link : '#' }}" target="_blank" rel="noopener" title="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="svg-icon">
                            <path d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="sub-footer">
        <div class="container">
            <div class="text-center">
                <p style="margin:0;">Copyright © {{ date('Y') }} {{ $siteTitle }}. All rights reserved. | Developed by <a href="https://websolutionbd24.com" target="_blank" rel="noopener" style="color: #fde047; font-weight: 700; text-decoration: underline;">WebSolutionBD24</a></p>
            </div>
        </div>
    </div>
</footer>

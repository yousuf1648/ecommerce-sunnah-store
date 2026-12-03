<footer>
    <div class="container">
        <div class="main-footer">
            <div class="footer-block contact-us">
                <h4>{{ config('app.name', 'Ecommerce') }}</h4>
                <p>
                    {!!website()->description!!}
                </p>

            </div>

            <div class="footer-block about-us">
                <h4>Information</h4>
                <ul>
                   @php
                       $policys = App\Policy::select('name','slug')->limit(10)->get();
                   @endphp
                   @foreach ($policys as $policy)
                       <li><a href="{{ route('policy',$policy->slug) }}">{{$policy->name}}</a></li>
                   @endforeach
                   <li> <a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-block org-info">
                <h4>Contact Information</h4>
                <p>
                    Address: {{website()->address}}
                </p>
                <p>
                    <b>Phone:</b>
                    {!!website()->phone!!}
                </p>

                <p>
                    <b>Email:</b>
                    <a href="mailto:{{website()->email}}">{{website()->email}}</a>
                </p>

                <div class="social-links">
                    <a href="https://www.facebook.com/ravogadget" target="_blank" rel="noopener" title="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="svg-icon">
                            <path
                                d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"
                            ></path>
                        </svg>
                    </a>

                    <a href="" target="_blank" rel="noopener" title="Youtube">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="svg-icon">
                            <path
                                d="M549.65 124.08c-6.28-23.72-24.79-42.39-48.33-48.79C458.15 64 288 64 288 64S117.85 64 74.68 75.29c-23.54 6.4-42.05 25.07-48.33 48.79C16 167.48 16 256 16 256s0 88.52 10.68 131.92c6.28 23.72 24.79 42.39 48.33 48.79C117.85 448 288 448 288 448s170.15 0 213.32-11.29c23.54-6.4 42.05-25.07 48.33-48.79 10.68-43.4 10.68-131.92 10.68-131.92s0-88.52-10.68-131.92zM232 337.65V174.35L387.18 256 232 337.65z"
                            ></path>
                        </svg>
                    </a>

                    <a href="" target="_blank" rel="noopener" title="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="svg-icon">
                            <path
                                d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2s34.4-58 36.2-93.9c2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"
                            ></path>
                        </svg>
                    </a>
                </div>

            </div>
        </div>
    </div>
    <div class="sub-footer">
        <div class="copyright-info">
            <div class="copyright-text text-center">
                <p>Copyright © {{date('Y')}} {{ config('app.name') }}. Developed by <a href="https://websolutionbd24.com/" style="font-weight: bolder;" target="_blank">Websolutionbd24.com</a></p>
            </div>
        </div>
    </div>
</footer>

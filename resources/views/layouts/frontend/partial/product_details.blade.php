@php
    $site = website();
    $cleanPhone = isset($site->phone) ? preg_replace('/[^0-9]/', '', $site->phone) : '';
    $waPhone = whatsapp_number();
    $pPrice = price($product->id);
    $salePrice = $pPrice[0] ? (float) $pPrice[0] : 0;
    $oldPrice = $pPrice[1] ? (float) $pPrice[1] : 0;
    $discountPct = $pPrice[2] ? round($pPrice[2]) : 0;
    $saveAmount = ($oldPrice > $salePrice && $salePrice > 0) ? ($oldPrice - $salePrice) : 0;
    $defaultVariantCodes = $pPrice[3] ?: [];
@endphp

<div class="ff-pdp-hero">
    <div class="container">
        <div class="row align-items-start">
            {{-- Left: Square Image Gallery --}}
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="ff-pd-gallery-card">
                    <div class="marks">
                        @if ($product->availability == "Out of stock")
                            <span class="mark bg-dark">Stock Out</span>
                        @elseif ($discountPct > 0)
                            <span class="mark ff-pd-discount-badge">-{{ $discountPct }}% OFF</span>
                        @endif
                        @if ($product->condition == "used")
                            <span class="mark bg-dark">Used</span>
                        @endif
                    </div>

                    <div class="product-img-holder ff-pd-img-holder">
                        <div id="main_image_0" class="product-img--main active" data-scale="2.0" data-image="{{ Storage::disk('public')->url('product/'.$product->cover_photo) }}">
                            <img width="658" height="823" class="main-img" src="{{ Storage::disk('public')->url('product/'.$product->cover_photo) }}" title="{{ $product->title }}" alt="{{ $product->title }}" />
                        </div>

                        @if ($product->others_photo)
                            @php $post_image = explode("|", $product->others_photo); @endphp
                            @foreach($post_image as $key => $s_image)
                                <div id="main_image_{{ $key+1 }}" class="product-img--main" data-scale="2.0" data-image="{{ Storage::disk('public')->url('product/'.$s_image) }}">
                                    <img width="658" height="823" class="main-img" src="{{ Storage::disk('public')->url('product/'.$s_image) }}" title="{{ $product->title }}" alt="{{ $product->title }}" />
                                </div>
                            @endforeach
                        @endif
                    </div>

                    @if ($product->others_photo)
                        <button type="button" class="ff-pd-gallery-nav ff-pd-gallery-prev" onclick="ffSlideGallery(-1)" aria-label="Previous image">
                            <i class="material-icons">chevron_left</i>
                        </button>
                        <button type="button" class="ff-pd-gallery-nav ff-pd-gallery-next" onclick="ffSlideGallery(1)" aria-label="Next image">
                            <i class="material-icons">chevron_right</i>
                        </button>
                    @endif
                </div>

                <ul class="thumbnails ff-pd-thumbs">
                    <li>
                        <a class="thumbnail ff-pd-thumb active" onclick="product_image(0); ffSelectThumb(this);" href="javascript:void(0)" title="{{ $product->title }}">
                            <img src="{{ Storage::disk('public')->url('product/cropped-'.$product->cover_photo) }}" alt="{{ $product->title }}" />
                        </a>
                    </li>
                    @if ($product->others_photo)
                        @php $post_image = explode("|", $product->others_photo); @endphp
                        @foreach($post_image as $key => $s_image)
                            <li>
                                <a class="thumbnail ff-pd-thumb" onclick="product_image({{ $key+1 }}); ffSelectThumb(this);" href="javascript:void(0)" title="{{ $product->title }}">
                                    <img src="{{ Storage::disk('public')->url('product/cropped-'.$s_image) }}" alt="{{ $product->title }}" />
                                </a>
                            </li>
                        @endforeach
                    @endif
                </ul>
            </div>

            {{-- Right: Product Details & Purchase Controls --}}
            <div class="col-lg-6" id="product">
                <div class="ff-pd-info-wrap">
                    <div class="ff-pd-meta-badges">
                        @if ($product->availability == "Out of stock")
                            <span class="ff-pd-badge ff-pd-badge-danger">Stock Out</span>
                        @else
                            <span class="ff-pd-badge ff-pd-badge-success">In Stock</span>
                        @endif
                        <a href="{{ route('category', $product->Category->slug) }}" class="ff-pd-badge ff-pd-badge-neutral">{{ $product->Category->name }}</a>
                        @if ($product->brand_id && $product->Brand)
                            <a href="{{ route('brand', $product->Brand->slug) }}" class="ff-pd-badge ff-pd-badge-neutral">{{ $product->Brand->name }}</a>
                        @endif
                    </div>

                    <h1 itemprop="name" class="ff-pd-title">{{ $product->title }}</h1>

                    @if ($product->short_description)
                        <div class="ff-pd-short-desc" itemprop="description">
                            {!! $product->short_description !!}
                        </div>
                    @endif

                    <div class="ff-pd-price-row">
                        <span class="ff-pd-price-new" id="sell_price">৳{{ number_format($salePrice) }}</span>
                        @if ($oldPrice > 0)
                            <span class="ff-pd-price-old" id="old_price">৳{{ number_format($oldPrice) }}</span>
                        @else
                            <span class="ff-pd-price-old" id="old_price"></span>
                        @endif
                        @if ($discountPct > 0)
                            <span class="ff-pd-price-off" id="ff-pd-off-badge">-{{ $discountPct }}% OFF</span>
                        @endif
                    </div>

                    @if ($product->availability != "Out of stock")
                        <form class="mb-0" action="{{ route('add_to_cart_with_quentity') }}" method="POST">
                            @csrf
                            <input type="hidden" name="pid" id="pid" value="{{ $product->id }}">

                            @if ($punits->count() > 0)
                                <div class="ff-pd-variants">
                                    @foreach ($punits as $i => $punit)
                                        @php $unit_values = explode(",", $punit->value); @endphp
                                        <div class="ff-pd-variant-group">
                                            <label class="ff-pd-section-label">Select {{ $punit->Unit->name }}</label>
                                            <select class="varient d-none" required name="varient[]" data-group="{{ $i }}">
                                                @foreach ($unit_values as $value)
                                                    <option value="{{ $value }}" {{ in_array($value, $defaultVariantCodes) ? 'selected' : '' }}>
                                                        {{ pu_val($value)->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="ff-variant-pills" data-group="{{ $i }}">
                                                @foreach ($unit_values as $value)
                                                    @php $isSelected = in_array($value, $defaultVariantCodes); @endphp
                                                    <button type="button"
                                                        class="ff-variant-pill {{ $isSelected ? 'active' : '' }}"
                                                        data-value="{{ $value }}"
                                                        data-group="{{ $i }}">
                                                        <span>{{ pu_val($value)->name }}</span>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Subtotal & Quantity Row --}}
                            <div class="ff-pd-subtotal-row">
                                <div class="ff-pd-subtotal-box">
                                    <span class="ff-pd-sub-label">Subtotal Price</span>
                                    <div class="ff-pd-sub-price-wrap">
                                        <span class="ff-pd-sub-price" id="ff-subtotal-price">৳{{ number_format($salePrice) }}</span>
                                        <span class="ff-pd-save-pill {{ $saveAmount > 0 ? '' : 'd-none' }}" id="ff-save-badge">
                                            Save ৳{{ number_format($saveAmount) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="ff-pd-qty-box">
                                    <span class="ff-pd-sub-label">Quantity</span>
                                    <label class="quantity ff-qty-stepper mb-0">
                                        <span class="ctl decrement"><i class="material-icons">remove</i></span>
                                        <span class="qty"><input type="text" name="quantity" id="input-quantity" value="1" size="2" readonly /></span>
                                        <span class="ctl increment"><i class="material-icons">add</i></span>
                                    </label>
                                </div>
                            </div>

                            <div id="message"></div>

                            @if ($salePrice > 0)
                                <div id="pactbtn" class="ff-pd-cta-grid">
                                    <button type="submit" name="submit" value="add_to_cart" class="ff-btn-cart submit-btn dtails_cart" data-loading-text="Loading...">
                                        <i class="material-icons">shopping_cart</i>
                                        <span>কার্টে যোগ করুন</span>
                                    </button>

                                    <button type="submit" name="submit" value="buy_now" class="ff-btn-buy submit-btn ff-btn-shake" data-loading-text="Loading...">
                                        <i class="material-icons">bolt</i>
                                        <span>এখনই কিনুন</span>
                                    </button>
                                </div>
                            @endif
                        </form>
                    @endif

                    {{-- Secondary Order Links: Call & WhatsApp --}}
                    <div class="ff-pd-secondary-grid">
                        @if (isset($site->phone) && $site->phone)
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', strip_tags($site->phone)) }}" class="ff-pd-sec-btn ff-pd-call-btn">
                                <i class="material-icons">call</i>
                                <div>
                                    <small>Call for Order</small>
                                    <strong>{{ $site->phone }}</strong>
                                </div>
                            </a>
                        @endif
                        @if ($waPhone)
                            <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('আসসালামু আলাইকুম, আমি "' . $product->title . '" পণ্যটি অর্ডার করতে চাই।') }}" target="_blank" rel="noopener" class="ff-pd-sec-btn ff-pd-wa-btn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="#15803d" aria-hidden="true">
                                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 20.16C10.57 20.16 9.11 19.76 7.84 19.01L7.54 18.83L4.42 19.65L5.25 16.61L5.05 16.3C4.23 14.99 3.79 13.47 3.79 11.91C3.79 7.37 7.5 3.67 12.05 3.67C14.25 3.67 16.32 4.53 17.88 6.09C19.44 7.65 20.29 9.72 20.29 11.92C20.29 16.46 16.59 20.16 12.05 20.16ZM16.57 13.99C16.32 13.87 15.11 13.27 14.88 13.19C14.65 13.11 14.49 13.07 14.32 13.31C14.16 13.56 13.68 14.11 13.54 14.28C13.4 14.44 13.25 14.46 13.01 14.34C12.76 14.22 11.96 13.95 11.01 13.11C10.27 12.45 9.77 11.64 9.63 11.39C9.49 11.14 9.61 11.01 9.74 10.89C9.85 10.78 9.99 10.6 10.11 10.46C10.23 10.31 10.28 10.21 10.36 10.04C10.44 9.88 10.4 9.73 10.34 9.61C10.28 9.49 9.78 8.28 9.58 7.79C9.38 7.31 9.18 7.38 9.03 7.37C8.89 7.36 8.72 7.36 8.56 7.36C8.39 7.36 8.12 7.42 7.9 7.67C7.67 7.92 7.03 8.52 7.03 9.73C7.03 10.94 7.92 12.11 8.04 12.27C8.16 12.44 9.78 14.93 12.26 16C12.85 16.25 13.31 16.41 13.67 16.52C14.26 16.71 14.8 16.68 15.23 16.62C15.7 16.55 16.69 16.02 16.89 15.44C17.1 14.86 17.1 14.37 17.04 14.27C16.98 14.16 16.82 14.11 16.57 13.99Z"/>
                                </svg>
                                <div>
                                    <small>Order via WhatsApp</small>
                                    <strong>Chat with us</strong>
                                </div>
                            </a>
                        @endif
                    </div>

                    {{-- 3-Column Delivery & Trust Strip --}}
                    <div class="ff-pd-trust-grid">
                        <div class="ff-pd-trust-item">
                            <span class="ff-pd-trust-icon"><i class="material-icons">local_shipping</i></span>
                            <div>
                                <strong>Fast Delivery</strong>
                                <p>২৪-৪৮ ঘণ্টার মধ্যে দ্রুত ডেলিভারি</p>
                            </div>
                        </div>
                        <div class="ff-pd-trust-item">
                            <span class="ff-pd-trust-icon"><i class="material-icons">payments</i></span>
                            <div>
                                <strong>Cash on Delivery</strong>
                                <p>পণ্য হাতে পেয়ে পেমেন্ট করুন</p>
                            </div>
                        </div>
                        <div class="ff-pd-trust-item">
                            <span class="ff-pd-trust-icon"><i class="material-icons">verified</i></span>
                            <div>
                                <strong>Quality Guarantee</strong>
                                <p>স্বাদ ও মানের নিশ্চয়তা</p>
                            </div>
                        </div>
                    </div>

                    {{-- Share Row --}}
                    <div class="ff-pd-share-row">
                        <span class="ff-pd-share-label">Share on:</span>
                        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                            <div class="sharethis-inline-share-buttons" style="z-index: 1;"></div>
                            <div class="copy_link">
                                <a id="product_link_{{ $product->id }}" href="javascript:void(0)" onclick="product_link_copy({{ $product->id }})" class="tooltip" rel="{{ route('product_details', $product->slug) }}"><i class="material-icons">link</i></a>
                                <span class="tooltip_content">Copy link</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

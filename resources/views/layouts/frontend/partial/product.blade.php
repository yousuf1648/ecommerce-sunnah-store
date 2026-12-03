@foreach ($products as $key => $product)
@php
    $pPrice = price($product->id);
@endphp
<div class="p-item">
    <div class="p-item-inner">
        <div class="marks">
            @if ($product->availability == "Out of stock")
                <span class="mark bg-dark">Stock Out</span>
            @else
                @if ($pPrice[2] > 0)
                    <span class="mark">-{{ number_format($pPrice[2]) }}%</span>
                @endif
            @endif

            @if ($product->condition == "used")
                <span class="mark bg-dark">Used</span>
            @endif
        </div>

        <div class="p-item-img">
            <a href="{{ route('product_details', $product->slug) }}">
                @mobile
                    <img src="{{ Storage::disk('public')->url('product/cropped-'.$product->cover_photo) }}" alt="{{ $product->title }}" width="228" height="228" loading="lazy" />
                @elsemobile
                    <img src="{{ Storage::disk('public')->url('product/xxsmall-'.$product->cover_photo) }}" alt="{{ $product->title }}" width="228" height="228" loading="lazy" />
                @endmobile
            </a>
        </div>

        <div class="p-item-details">
            <h4 class="p-item-name">
                <a href="{{ route('product_details', $product->slug) }}" title="{{ $product->title }}">{{ str_limit($product->title, 55) }}</a>
            </h4>

            <div class="p-item-price">
                @if ($pPrice[0])
                    <span class="price-new">৳{{ number_format($pPrice[0]) }}</span>
                @endif
                @if ($pPrice[1])
                    <span class="price-old">৳{{ number_format($pPrice[1]) }}</span>
                @endif
            </div>

            <div class="product_btn">
                @if ($pPrice[0])
                    @if ($product->availability == "Out of stock")
                        <a href="{{ route('product_details', $product->slug) }}" class="buy_now stock_out">
                            <i class="material-icons">remove_shopping_cart</i> Stock Out
                        </a>
                    @else
                        <a href="{{ route('product_details', $product->slug) }}" class="buy_now">
                            <i class="material-icons">shopping_cart</i> অর্ডার করুন
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

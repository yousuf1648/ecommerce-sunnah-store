@foreach ($products as $key=>$product)
<div class="p-item">
    <div class="p-item-inner">
        <div class="marks">
            @if ($product->availability=="Out of stock")
              <span class="mark bg-dark">Stock Out</span>
            @else
              @if (price($product->id)[2]>0)
                <span class="mark ">{{ number_format(price($product->id)[2]) }}% OFF</span>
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

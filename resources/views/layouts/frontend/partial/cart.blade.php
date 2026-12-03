@php
    $total = 0;
@endphp
<div class="drawer m-cart" id="m-cart">
    <div class="title">
        <p>YOUR CART</p>
        <span class="mc-toggler loaded" title="Close"><i class="material-icons">close</i></span>
    </div>
    <div class="content mt-0">
        @if (session('cart') && count(session('cart')) > 0)
            @foreach (session('cart') as $code => $details)
                @php
                    $variantItem = variant($code);
                @endphp
                @if ($variantItem && $variantItem->Product)
                    @php
                        $total += $variantItem->sale_price * $details['quantity'];
                    @endphp
                    <div class="item">
                        <div class="image">
                            <img src="{{ Storage::disk('public')->url('product/cropped-'.$variantItem->Product->cover_photo) }}" alt="{{ $variantItem->Product->title }}" width="52" height="52">
                        </div>
                        <div class="info">
                            <div class="name">
                                <a href="{{ route('product_details', $variantItem->Product->slug) }}">{{ $variantItem->title }}</a>
                            </div>
                            <span class="amount">৳{{ number_format($variantItem->sale_price) }}</span>
                            <i class="material-icons">clear</i>
                            <span>{{ $details['quantity'] }}</span>
                            <span class="eq">=</span>
                            <span class="total">৳{{ number_format($details['quantity'] * $variantItem->sale_price) }}</span>
                        </div>
                        <a class="remove" href="{{ route('cart_remove', $code) }}" title="Remove"><i class="material-icons" aria-hidden="true">delete</i></a>
                    </div>
                @endif
            @endforeach
        @else
            <div class="text-center py-5">
                <i class="material-icons" style="font-size:48px;color:var(--ff-text-muted);">shopping_basket</i>
                <p class="mt-2 mb-3 text-muted">Your cart is currently empty.</p>
                <a href="{{ route('product_type', 'all') }}" class="btn submit">Browse Shop</a>
            </div>
        @endif
    </div>
    @if (session('cart') && count(session('cart')) > 0)
        <div class="footer">
            <div class="total">
                <div class="title" style="background:none;color:var(--ff-text);padding:0;">Total</div>
                <div class="amount">৳{{ number_format($total) }}</div>
            </div>
            <div class="checkout-btn">
                <a href="{{ route('cart') }}"><button type="button" class="btn btn-view-cart">View Cart</button></a>
                <a href="{{ route('checkout') }}"><button type="button" class="btn">Checkout</button></a>
            </div>
        </div>
    @endif
</div>

@if (session('cart'))
@php
    $total = 0;
@endphp
    <div class="drawer m-cart" id="m-cart">
        <div class="title">
            <p>YOUR CART</p>
            <span class="mc-toggler loaded" title="item(s)"><i class="material-icons">close</i></span>
        </div>
        <div class="content mt-0">
            @foreach (session('cart') as $code => $details)
            @php
                $total +=  variant($code)->sale_price * $details['quantity'];
            @endphp
                <div class="item">
                    <div class="image"><img src="{{ Storage::disk('public')->url('product/cropped-'.variant($code)->Product->cover_photo) }}" alt="{{variant($code)->Product->title}}" width="47" height="47"></div>
                    <div class="info">
                        <div class="name">
                            <a class="text-dark" href="{{ route('product_details',variant($code)->Product->slug) }}">{{variant($code)->title}}</a>
                        </div>
                        <span class="amount">{{ number_format(variant($code)->sale_price) }}৳</span>
                        <i class="material-icons">clear</i>
                        <span>{{ $details['quantity'] }}</span>
                        <span class="eq">=</span>
                        <span class="total">{{ number_format($details['quantity']*variant($code)->sale_price) }}৳</span>
                    </div>
                    <a class="remove text-dark" href="{{ route('cart_remove',$code) }}" title="Remove"><i class="material-icons" aria-hidden="true">delete</i></a>
                </div>
            @endforeach
        </div>
        <div class="footer">
            <div class="total">
                <div class="title">Total</div>
                <div class="amount">{{ number_format($total) }}৳</div>
            </div>
            <div class="checkout-btn">
                <a href="{{ route('cart') }}" style="margin-bottom: 1px;"><button class="btn submit" style="background: #000;">View cart</button></a>
                <a href="{{ route('checkout') }}"><button class="btn submit">Checkout</button></a>
            </div>
        </div>
    </div>
@endif

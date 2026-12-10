@if(session('cart') && count(session('cart')) > 0)
    <form action="{{ route('cart_update') }}" method="post">
        @csrf
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="ff-cart-card">
                    <div class="table-responsive">
                        <table class="table ff-cart-table">
                            <thead>
                                <tr>
                                    <th class="text-center rs-none">Image</th>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th class="text-right rs-none">Unit Price</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach(session('cart') as $code => $details)
                                    @php
                                        $v = variant($code);
                                        if (!$v) continue;
                                        $total += $v->sale_price * $details['quantity'];
                                    @endphp
                                    <tr>
                                        <input type="hidden" name="code[]" value="{{ $code }}">
                                        <td class="text-center rs-none">
                                            <a href="{{ route('product_details', $v->Product->slug) }}">
                                                <img src="{{ Storage::disk('public')->url('product/cropped-'.$v->Product->cover_photo) }}"
                                                    alt="{{ $v->Product->title }}"
                                                    class="ff-cart-thumb" />
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('product_details', $v->Product->slug) }}" class="ff-cart-prod-title">
                                                {{ $v->Product->title }}
                                            </a>
                                            <div class="ff-cart-variant">{!! $v->variant !!}</div>
                                        </td>
                                        <td>
                                            <div class="ff-cart-qty-wrap">
                                                <div class="ff-cart-stepper" data-code="{{ $code }}">
                                                    <button type="button" class="ff-cart-step" data-step="-1" aria-label="Decrease" {{ $details['quantity'] <= 1 ? 'disabled' : '' }}><i class="material-icons">remove</i></button>
                                                    <input name="quantity[]" type="number" class="ff-cart-qty-input" value="{{ $details['quantity'] }}" min="1" max="999">
                                                    <button type="button" class="ff-cart-step" data-step="1" aria-label="Increase"><i class="material-icons">add</i></button>
                                                </div>
                                                <a href="{{ route('cart_remove', $code) }}" class="ff-cart-remove-btn" data-code="{{ $code }}" title="Remove">
                                                    <i class="material-icons">delete_outline</i>
                                                </a>
                                            </div>
                                        </td>
                                        <td class="text-right rs-none">৳{{ number_format($v->sale_price) }}</td>
                                        <td class="text-right font-weight-bold" style="color: #159758;">
                                            ৳{{ number_format($v->sale_price * $details['quantity']) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="ff-cart-summary-card">
                    <h3 class="ff-cart-summary-title">Order Summary</h3>
                    <div class="ff-cart-summary-row">
                        <span>Sub-Total</span>
                        <strong>৳{{ number_format($total) }}</strong>
                    </div>
                    <div class="ff-cart-summary-row total">
                        <span>Total</span>
                        <span>৳{{ number_format($total) }}</span>
                    </div>

                    <div class="ff-cart-actions">
                        <a href="{{ route('checkout') }}" class="ff-cart-btn-confirm">
                            <i class="material-icons" style="font-size: 18px;">check_circle</i>
                            <span>Confirm Order</span>
                        </a>
                        <noscript><button type="submit" class="ff-cart-btn-update">Update Cart</button></noscript>
                        <a href="{{ route('home') }}" class="ff-cart-btn-continue">
                            <i class="material-icons" style="font-size: 18px;">arrow_back</i>
                            <span>Continue Shopping</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@else
    <div class="ff-cart-card ff-cart-empty">
        <i class="material-icons">shopping_basket</i>
        <h4>আপনার কার্টটি বর্তমানে খালি</h4>
        <p class="text-muted mb-4">নতুন পণ্য কার্টে যোগ করতে শপ ভিজিট করুন।</p>
        <a href="{{ route('home') }}" class="ff-cart-btn-confirm" style="display: inline-flex; padding: 0 28px;">
            Continue Shopping
        </a>
    </div>
@endif

@extends('layouts.frontend.app')

@section('title')
    {{$title}}
@endsection

@section('meta')

@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}?v={{ filemtime(public_path('assets/css/checkout.css')) }}">
@endpush

@section('content')
<section class="after-header p-tb-10">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a>
            </li>
            <li><a href="{{ route('cart') }}">Shopping Cart</a></li>
            <li><a href="">Checkout</a></li>
        </ul>
    </div>
</section>

<section class="ff-checkout-page checkout">
    <div class="container">
        <h1 class="ff-checkout-title">Checkout</h1>
        <form class="checkout-content" action="{{ route('checkout_sdifei56') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-lg-7 mb-4">
                    <div class="ff-checkout-alert">
                        <i class="material-icons" style="font-size: 18px;">info</i>
                        <span>বিদ্রঃ দ্রুত ডেলিভারী নিশ্চিত করার জন্য সঠিক ভাবে আপনার ঠিকানা লিখুন (জেলা ও উপজেলা উল্লেখ করুন)।</span>
                    </div>

                    <div class="ff-checkout-card">
                        <div class="ff-checkout-card-head">
                            <h2>Billing &amp; Shipping Information</h2>
                        </div>
                        <div class="address">
                            <div class="form-group">
                                <label>Your Name (আপনার নাম) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}" placeholder="Your Name" required>
                            </div>

                            <div class="form-group">
                                <label>Phone (আপনার ফোন নম্বর) <span class="text-danger">*</span></label>
                                <input required type="text" id="phone" class="form-control" placeholder="01XXXXXXXXX" name="phone" value="{{ old('phone', Auth::check() ? Auth::user()->phone : '') }}">
                            </div>

                            <div class="form-group">
                                <label>Enter Your Full Address (আপনার ঠিকানা) <span class="text-danger">*</span></label>
                                <textarea rows="3" class="form-control" name="address" placeholder="House number, Road number, Thana, District" required>{{ old('address', Auth::check() ? Auth::user()->address : '') }}</textarea>
                            </div>

                            <div class="form-group mb-0">
                                <label>Comments (আপনার কোন মন্তব্য থাকলে এখানে লিখুন)</label>
                                <textarea rows="2" class="form-control" name="comments" placeholder="আপনার কোন মন্তব্য থাকলে এখানে লিখুন">{{ old('comments') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="inside" value="{{$inside}}">
                <input type="hidden" id="beside" value="{{$beside}}">
                <input type="hidden" id="outside" value="{{$outside}}">
                <input type="hidden" id="discount" value="0">

                <div class="col-lg-5 mb-4 sticky-sidebar-wrapper">
                    <div class="ff-checkout-card">
                        <div class="ff-checkout-card-head">
                            <h2>Order Summary</h2>
                        </div>
                        <div class="order-summary">
                            @if ($carts)
                                @php $total = 0; @endphp
                                <p class="text-muted mb-2" style="font-size: 13px;"><span id="ff-co-count">{{ count($carts) }}</span> Product(s) in cart</p>

                                <table class="table ff-checkout-table w-100 checkout-data">
                                    <tbody>
                                        @foreach ($carts as $code => $details)
                                            @php
                                                $v = variant($code);
                                                if (!$v) continue;
                                                $total += $v->sale_price * $details['quantity'];
                                            @endphp
                                            <tr class="ff-co-item">
                                                <input type="hidden" name="code[]" value="{{ $code }}">
                                                <input type="hidden" name="quantity[]" value="{{ $details['quantity'] }}">
                                                <td width="14%" class="ff-co-thumb">
                                                    <img src="{{ Storage::disk('public')->url('product/cropped-'.$v->Product->cover_photo) }}" class="ff-checkout-thumb" alt="{{ $v->Product->title }}">
                                                </td>
                                                <td width="50%" class="ff-co-info">
                                                    <a href="{{ route('product_details', $v->Product->slug) }}" style="color:#212b36;">
                                                        <strong class="ff-co-title">{{ $v->Product->title }}</strong>
                                                    </a>
                                                    <div class="text-muted ff-co-variant" style="font-size: 12px;">{!! $v->variant !!}</div>
                                                </td>
                                                <td width="18%" class="text-nowrap ff-co-qty">
                                                    <strong>{{ $v->sale_price }}৳</strong> × {{ $details['quantity'] }}
                                                </td>
                                                <td width="18%" class="text-right text-nowrap ff-co-total">
                                                    <strong>{{ number_format($v->sale_price * $details['quantity']) }}৳</strong>
                                                    <a class="ff-checkout-remove" href="{{ route('cart_remove', $code) }}" title="Remove">×</a>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr>
                                            <input type="hidden" name="subtotal" value="{{ $total }}" id="sub_total">
                                            <td colspan="3"><strong>Subtotal</strong></td>
                                            <td class="text-right"><strong><span id="sub_total_show">{{ number_format($total) }}</span>৳</strong></td>
                                        </tr>
                                        <tr class="woocommerce-shipping-totals shipping ff-co-shipping">
                                            <td colspan="1"><strong>Shipping</strong></td>
                                            <td class="text-right" colspan="3" data-title="Shipping">
                                                <select required name="shipping" id="shipping" class="ff-checkout-shipping-select">
                                                    <option value="">-- Select Area --</option>
                                                    @php $shipLabel = function ($n) { return $n > 0 ? number_format($n).' ৳' : 'ফ্রি'; }; @endphp
                                                    <option value="inside" {{ old('shipping') == 'inside' ? 'selected' : '' }}>Inside Dhaka - {{ $shipLabel($inside) }}</option>
                                                    @foreach (citys() as $city)
                                                        <option value="beside">{{$city->name}} - {{ $shipLabel($beside) }}</option>
                                                    @endforeach
                                                    <option value="outside" {{ old('shipping') == 'outside' ? 'selected' : '' }}>Outside Dhaka - {{ $shipLabel($outside) }}</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr id="discount_row" style="display:none;">
                                            <td colspan="3"><strong>Discount</strong></td>
                                            <td class="text-right text-danger"><strong>-<span id="discount_show">0</span>৳</strong></td>
                                        </tr>
                                        <tr class="ff-checkout-total-row">
                                            <td colspan="3"><strong>TOTAL</strong></td>
                                            <td class="text-right"><strong><span id="grand_total">{{ number_format($total) }}</span>৳</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            @endif

                            <div class="ff-coupon-row">
                                <input type="text" id="coupon" class="form-control" placeholder="Enter coupon code" name="coupon" value="">
                                <button type="button" class="ff-coupon-btn" id="apply_coupon">Apply</button>
                            </div>

                            <div class="payment-methods" id="payment_method">
                                <h4 class="font-weight-bold mb-2" style="font-size: 15px; color: #212b36;">Payment Methods</h4>
                                <div class="wc_payment_method payment_method_cod">
                                    <div class="ff-payment-box">
                                        <label class="ff-payment-option">
                                            <input type="radio" class="input-radio" name="payment_method" value="Cash" checked="checked" />
                                            <span>Cash on delivery</span>
                                        </label>
                                        <label class="ff-payment-option">
                                            <input type="radio" class="input-radio" name="payment_method" value="Online" />
                                            <span>Online Payment</span>
                                        </label>
                                    </div>

                                    <div id="online_payment" class="@if ($advance==0) d-none @endif">
                                        <div class="order-notice-box">
                                            <input type="hidden" id="cash_on_advance" value="{{$advance}}">
                                            <div class="notice-header">
                                                <i class="material-icons">info_outline</i>
                                                অর্ডার করার নিয়মাবলী
                                            </div>
                                            <div class="notice-content">
                                               <p>
                                                 ১. এই পণ্যটি অর্ডার করতে অগ্রিম হিসেবে আমাদের
                                                <span class="badge-dark" id="product_advance">{{$advance}}</span> টাকা প্রদান করতে হবে।
                                                এই টাকাটা টোটাল বিল থেকে বাদ দেওয়া হবে।
                                               </p>
                                                @php $payAccounts = payment_accounts(); @endphp
                                                <p>২. নিচের যেকোনো নম্বরে টাকা পাঠান:</p>
                                                @forelse ($payAccounts as $method => $acc)
                                                    <div class="ff-pay-acc">
                                                        <span class="badge-dark">{{ $acc['bn'] }} ({{ $acc['type'] }})</span>
                                                        <span class="text-highlight">{{ $acc['number'] }}</span>
                                                        <small>{{ $acc['type'] == 'Merchant' ? 'Payment অপশন থেকে পেমেন্ট করুন' : 'Send Money করুন' }}</small>
                                                    </div>
                                                @empty
                                                    <p class="text-danger">পেমেন্ট নম্বর এখনো যোগ করা হয়নি। অর্ডারের জন্য আমাদের ফোন করুন।</p>
                                                @endforelse
                                                @if (!empty(website()->phone))
                                                <p class="mt-2">
                                                ৩. যেকোনো ধরনের তথ্যের জন্য
                                                <a href="tel:{{ website()->phone }}" class="phone-link">{{ website()->phone }}</a> নম্বরে ফোন করুন।
                                                </p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group clearfix">
                                            <label>আপনি কোন মাধ্যমে টাকা পাঠিয়েছেন সেটি সিলেক্ট করুন <i class="text-danger"> *</i></label>
                                            <select name="advance_method" id="advance_method" class="form-control">
                                                <option value="">-- মাধ্যম বাছাই করুন --</option>
                                                @foreach ($payAccounts as $method => $acc)
                                                    <option value="{{ $method }}" {{ old('advance_method') == $method ? 'selected' : '' }}>{{ $acc['name'] }} ( {{ $acc['type'] }} )</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div id="account_details">
                                            <div class="form-group">
                                                <label>যে নম্বর থেকে টাকা পাঠিয়েছেন <i class="text-danger"> *</i></label>
                                                <input type="text" id="ac_no" class="form-control" placeholder="যে নম্বর থেকে টাকা পাঠিয়েছেন সেটা লিখুন।" pattern="\+?[0-9]*" title="Enter your real number like: 01XXXXXXXXX OR +8801XXXXXXXXX" minlength="11" maxlength="15" name="ac_no" value="{{ old('ac_no') }}">
                                            </div>

                                            <div class="form-group">
                                                <label>Transaction ID <i class="text-danger"> *</i></label>
                                                <input type="text" id="adv_trans_id" class="form-control" placeholder="Transaction ID (TrxID) লিখুন।" name="adv_trans_id" value="{{ old('adv_trans_id') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group place-order mb-0 mt-3">
                                <button type="submit" class="ff-place-order-btn">অর্ডার কনফার্ম করুন</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('js')
    <script src="{{ asset('js/checkout.js') }}?v={{ filemtime(public_path('js/checkout.js')) }}"></script>
@endpush

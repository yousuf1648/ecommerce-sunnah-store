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
                                <input type="text" class="form-control" name="name" value="{{ Auth::check() ? Auth::user()->name : '' }}" placeholder="Your Name" required>
                            </div>

                            <div class="form-group">
                                <label>Phone (আপনার ফোন নম্বর) <span class="text-danger">*</span></label>
                                <input required type="text" id="phone" class="form-control" placeholder="01XXXXXXXXX" name="phone" value="{{ Auth::check() ? Auth::user()->phone : '' }}">
                            </div>

                            <div class="form-group">
                                <label>Enter Your Full Address (আপনার ঠিকানা) <span class="text-danger">*</span></label>
                                <textarea rows="3" class="form-control" name="address" placeholder="House number, Road number, Thana, District" required>{{ Auth::check() ? Auth::user()->address : '' }}</textarea>
                            </div>

                            <div class="form-group mb-0">
                                <label>Comments (আপনার কোন মন্তব্য থাকলে এখানে লিখুন)</label>
                                <textarea rows="2" class="form-control" name="comments" placeholder="আপনার কোন মন্তব্য থাকলে এখানে লিখুন"></textarea>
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
                                <p class="text-muted mb-2" style="font-size: 13px;">{{ count($carts) }} Product(s) in cart</p>

                                <table class="table ff-checkout-table w-100 checkout-data">
                                    <tbody>
                                        @foreach ($carts as $code => $details)
                                            @php
                                                $v = variant($code);
                                                if (!$v) continue;
                                                $total += $v->sale_price * $details['quantity'];
                                            @endphp
                                            <tr>
                                                <input type="hidden" name="code[]" value="{{ $code }}">
                                                <input type="hidden" name="quantity[]" value="{{ $details['quantity'] }}">
                                                <td width="14%">
                                                    <img src="{{ Storage::disk('public')->url('product/cropped-'.$v->Product->cover_photo) }}" class="ff-checkout-thumb" alt="{{ $v->Product->title }}">
                                                </td>
                                                <td width="50%">
                                                    <a href="{{ route('product_details', $v->Product->slug) }}" style="color:#212b36;">
                                                        <strong>{{ $v->Product->title }}</strong>
                                                    </a>
                                                    <div class="text-muted" style="font-size: 12px;">{!! $v->variant !!}</div>
                                                </td>
                                                <td width="18%" class="text-nowrap">
                                                    <strong>{{ $v->sale_price }}৳</strong> × {{ $details['quantity'] }}
                                                </td>
                                                <td width="18%" class="text-right text-nowrap">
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
                                        <tr class="woocommerce-shipping-totals shipping">
                                            <td colspan="1"><strong>Shipping</strong></td>
                                            <td class="text-right" colspan="3" data-title="Shipping">
                                                <select required name="shipping" id="shipping" class="ff-checkout-shipping-select">
                                                    <option value="">-- Select Area --</option>
                                                    <option value="inside">Inside Dhaka {{$inside}} BDT</option>
                                                    @foreach (citys() as $city)
                                                        <option value="beside">{{$city->name}} {{$beside}} BDT</option>
                                                    @endforeach
                                                    <option value="outside">Outside Dhaka {{$outside}} BDT</option>
                                                </select>
                                            </td>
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
                                                <p>
                                                ২. অনুগ্রহ করে <span class="badge-dark">বিকাশ / নগদ</span> থেকে পেমেন্ট করার জন্য
                                                <span class="text-highlight">( 01319515133 )</span> নম্বরে বিকাশ/নগদ এর মাধ্যমে <span class="badge-dark">Send Money</span> করুন।
                                                </p>
                                                <p>
                                                ৩. যেকোনো ধরনের তথ্যের জন্য
                                                <a href="tel:01957995131" class="phone-link">01957995131</a> নম্বরে ফোন করুন।
                                                </p>
                                            </div>
                                        </div>

                                        <div class="form-group clearfix">
                                            <label>আপনি কোন মাধ্যমে টাকা পাঠিয়েছেন সেটি সিলেক্ট করুন <i class="text-danger"> *</i></label>
                                            <select name="advance_method" id="advance_method" class="form-control">
                                                <option value="">-- বিকাশ/নগদ বাছাই করুন --</option>
                                                <option value="Bkash">Bkash ( Personal )</option>
                                                <option value="Nagad">Nagad ( Personal )</option>
                                            </select>
                                        </div>

                                        <div id="account_details">
                                            <div class="form-group">
                                                <label>আপনার বিকাশ/নগদ নম্বর লিখুন <i class="text-danger"> *</i></label>
                                                <input type="text" id="ac_no" class="form-control" placeholder="যে নম্বর থেকে টাকা পাঠিয়েছেন সেটা লিখুন।" pattern="\+?[0-9]*" title="Enter your real number like: 01XXXXXXXXX OR +8801XXXXXXXXX" minlength="11" maxlength="15" name="ac_no" value="">
                                            </div>

                                            <div class="form-group">
                                                <label>Transaction ID <i class="text-danger"> *</i></label>
                                                <input type="text" id="adv_trans_id" class="form-control" placeholder="বিকাশ/নগদ এর Transaction ID লিখুন।" name="adv_trans_id" value="">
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
    <script src="{{ asset('js/checkout.js') }}"></script>
@endpush

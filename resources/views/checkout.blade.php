@extends('layouts.frontend.app')

@section('title')
    {{$title}}
@endsection

@section('meta')

@endsection

@push('css')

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

<section class="checkout m-tb-15">
    <div class="container">
        <h1 class="page-title">Checkout</h1>
        <form class="checkout-content" action="{{ route('checkout_sdifei56') }}" method="POST" >
            @csrf
            <div class="row">
                <div class="col-lg-7 pr-lg-4 mb-4">
                    <p style="font-weight: bold;color:#ec214a;margin: 10px 0; font-size: 14px;">বিদ্রঃ দ্রুত ডেলিভারী নিশ্চিত করার জন্য সঠিক ভাবে আপনার ঠিকানা লিখুন (জেলা উপজেলা উল্লেখ করুন)।</p>
                    <div class="page-section ws-box">
                        <div class="section-head">
                            <h2>Billing & Shipping Information</h2>
                        </div>
                        @auth
                        <div class="address">
                            <div class="form-group">
                                <label>Your Name (আপনার নাম) * </label>
                                <input type="text" class="form-control" name="name" value="{{Auth::user()->name}}" placeholder="Your Name" required>
                            </div>

                            <div class="form-group">
                                <label>Phone (আপনার ফোন নম্বর) *</label>
                                <input required type="text" id="phone" class="form-control" placeholder="Phone Number" name="phone" value="{{Auth::user()->phone}}">
                            </div>
                            <div class="form-group">
                                <label>Enter Your Full Address (আপনার ঠিকানা) *</label>
                                <textarea rows="4" class="form-control" name="address" placeholder="(আপনার ঠিকানা) House number, Road number, City" required>{{Auth::user()->address}}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Comments (আপনার কোন মন্তব্য থাকলে এখানে লিখুন)</label>
                                <textarea rows="3" class="form-control" name="comments" placeholder="আপনার কোন মন্তব্য থাকলে এখানে লিখুন"></textarea>
                            </div>
                        </div>
                        @else
                        <div class="address">
                            <div class="form-group">
                                <label>Your Name (আপনার নাম) * </label>
                                <input type="text" class="form-control" name="name" value="" placeholder="Your Name" required>
                            </div>

                            <div class="form-group">
                                <label>Phone (আপনার ফোন নম্বর) *</label>
                                <input required type="text" id="phone" class="form-control" placeholder="Phone Number" name="phone" value="">
                            </div>
                            <div class="form-group">
                                <label>Enter Your Full Address (আপনার ঠিকানা) *</label>
                                <textarea rows="4" class="form-control" name="address" placeholder="(আপনার ঠিকানা) House number, Road number, City" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Comments (আপনার কোন মন্তব্য থাকলে এখানে লিখুন)</label>
                                <textarea rows="3" class="form-control" name="comments" placeholder="আপনার কোন মন্তব্য থাকলে এখানে লিখুন"></textarea>
                            </div>
                        </div>
                        @endauth
                    </div>
                </div>

                <input type="hidden" id="inside" value="{{$inside}}">
                <input type="hidden" id="beside" value="{{$beside}}">
                <input type="hidden" id="outside" value="{{$outside}}">
                <input type="hidden" id="discount" value="0">

                <div class="col-lg-5 mb-4 sticky-sidebar-wrapper">

                    <div class="page-section ws-box">
                        <div class="section-head">
                            <h2>Order Summary</h2>
                        </div>
                        <div class="order-summary">
                            @if ($carts)
                            @php
                                $total = 0;
                            @endphp
                                <p>{{count($carts)}} Product in cart</p>

                                <table class="summary_table table table-responsive table-bordered w-100 bg-white checkout-data" style="font-size:14px;background-color:#FFF;">
                                    <tbody>
                                    @foreach ($carts as $code => $details)
                                    @php
                                        $total += variant($code)->sale_price * $details['quantity'];
                                    @endphp
                                        <tr>
                                            <input type="hidden" name="code[]" value="{{ $code }}">
                                            <input type="hidden" name="quantity[]" value="{{ $details['quantity'] }}">
                                            <td width="10%"><img src="{{ Storage::disk('public')->url('product/cropped-'.variant($code)->Product->cover_photo) }}" style="max-height: 40px;"></td>
                                            <td width="60%">
                                                <a href="{{ route('product_details',variant($code)->Product->slug) }}">
                                                    <strong>{{ variant($code)->Product->title }}</strong>
                                                    <small>
                                                        <br>
                                                        {!!variant($code)->variant!!}
                                                    </small>
                                                </a>
                                            </td>
                                            <td width="15%"><strong>{{variant($code)->sale_price}}</strong><sup>৳</sup> x <strong>{{$details['quantity']}}</strong></td>
                                            <td width="15%" class="text-right" style="position: relative;">
                                                <a class="remove text-dark text-right" style="position: absolute; top: 2px; right: 2px; background: #ec214a; padding: 1px 6px; border-radius: 50%; color: white!important; font-weight: 600;" href="{{ route('cart_remove',$code) }}" title="Remove">x</a>
                                                <strong>{{ number_format(variant($code)->sale_price * $details['quantity']) }}</strong><sup>৳</sup>

                                            </td>
                                        </tr>
                                    @endforeach



                                        <tr>
                                            <input type="hidden" name="subtotal" value="{{ $total }}" id="sub_total">
                                            <td colspan="3" style="text-align:left;"><strong>Subtotal</strong></td>
                                            <td class="text-right"><strong><span id="sub_total_show">{{ number_format($total) }}</span></strong><sup>৳</sup></td>
                                        </tr>
                                        <tr class="woocommerce-shipping-totals shipping">
                                            <td class="pt-3 pb-3" style="vertical-align: middle;" colspan="1">Shipping</td>
                                            <td class="text-right pt-3 pb-3" colspan="3" data-title="Shipping">
                                                <select required name="shipping" id="shipping" style="max-width: 250px;">
                                                    <option value="">-- Select Area --</option>
                                                    <option value="inside">Inside Dhake {{$inside}} BDT</option>
                                                    @foreach (citys() as $city)
                                                        <option value="beside">{{$city->name}} {{$beside}} BDT</option>
                                                    @endforeach
                                                    <option value="outside">Outside Dhake {{$outside}} BDT</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr style="background: #fafafa;">
                                            <td colspan="3"><strong>TOTAL</strong></td>
                                            <td class="text-right"><strong><span id="grand_total">{{ number_format($total) }}</span></strong><sup>৳</sup></td>
                                        </tr>

                                    </tbody>
                                </table>
                            @endif

                            <div class="m-tb-15">
                                <div class="form-group clearfix">
                                    <div style="width: calc(100% - 93px);float: left; margin-right: 10px;">
                                        <input type="text" id="coupon" class="form-control" placeholder="Enter coupon code" name="coupon" value="">
                                    </div>
                                    <button class="btn btn-dark  btn-rounded" id="apply_coupon">Apply</button>
                                </div>
                            </div>

                            <div class="payment-methods" id="payment_method">
                                <h4 class="title font-weight-bold ls-25 pb-0 mb-1">Payment Methods</h4>
                                <div class="wc_payment_method payment_method_cod mt-2">

                                    <div class="m-tb-15" style="border: 1px solid #e1e1e1;padding: 10px;border-radius: 5px;">
                                        <label for="payment_method_cod" class="font-weight-bolder" style="font-size: 14px;"> <input type="radio" class="input-radio" name="payment_method" value="Cash" checked="checked" /> Cash on delivery </label> <br>

                                        <label for="payment_method_cod" class="font-weight-bolder" style="font-size: 14px;"> <input type="radio" class="input-radio" name="payment_method" value="Online" /> Online Payment </label>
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
                                                {{-- <option selected value="Bkash">Bkash Payment Gateway</option> --}}
                                                <option value="">-- বিকাশ/নগদ বাছাই করুন --</option>
                                                <option value="Bkash">Bkash ( Personal )</option>
                                                <option value="Nagad">Nagad ( Personal )</option>
                                                {{-- <option value="Rocket">Rocket ( Personal )</option> --}}
                                            </select>
                                        </div>

                                        <div id="account_details">
                                            <div class="form-group">
                                                <label>আপনার বিকাশ/নগদ নম্বর লিখুন <i class="text-danger"> *</i></label>
                                                <input type="text" id="ac_no" class="form-control" placeholder="যে নম্বর থেকে টাকা পাঠিয়েছেন সেটা লিখুন।" pattern="\+?[0-9]*" title="Enter your real number like: 01XXXXXXXXX OR +8801XXXXXXXXX" minlength="11" maxlength="15" name="ac_no" value="">
                                            </div>

                                            <div class="form-group">
                                                <label>Transaction ID <i class="text-danger"> *</i></label>
                                                <input type="text" id="adv_trans_id" class="form-control" placeholder="বিকাশ/নগদ এর Transiction ID লিখুন।" name="adv_trans_id" value="">
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="form-group place-order pt-6">
                                <button type="submit" class="btn btn-dark btn-block btn-rounded w-100">Place Order</button>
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

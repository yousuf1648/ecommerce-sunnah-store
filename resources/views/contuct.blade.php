@extends('layouts.frontend.app')

@section('title')
	{{$title}}
@endsection

@section('meta')
   <meta name='subject' content='ecommerce'>
   <meta name='title' content='{{$title}} : {{ config('app.name') }}'>
   <meta name='description' content='@if (isset(website()->meta_tag)) {{website()->meta_tag}} @endif'>
   <meta name='keywords' content='@if (isset(website()->meta_keyword)) {{website()->meta_keyword}} @endif'>
   <meta name='copyright' content='websolutionbd24.com'>
   <meta name='author' content='yousuf1648|websolutionbd24.com'>
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/contact.css') }}?v={{ filemtime(public_path('assets/css/contact.css')) }}">
@endpush

@section('content')
<section class="after-header p-tb-10">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a>
            </li>
            <li><a href="">Contact Us</a></li>
        </ul>
    </div>
</section>

<section class="ff-contact-page">
    <div class="container">
        <div class="ff-contact-header">
            <h1>Contact Us</h1>
            <p>যেকোনো প্রশ্ন, অর্ডার বা তথ্যের জন্য আমাদের সাথে যোগাযোগ করুন</p>
        </div>

        <div class="ff-contact-cards">
            <div class="ff-contact-card">
                <span class="ff-contact-icon"><i class="material-icons">phone</i></span>
                <div>
                    <span class="ff-contact-card-label">Contact Us (10 AM - 7 PM)</span>
                    <div class="ff-contact-card-val">
                        <a href="tel:{{ website()->phone ?? '' }}">{!! website()->phone ?? '' !!}</a>
                    </div>
                </div>
            </div>

            <div class="ff-contact-card">
                <span class="ff-contact-icon"><i class="material-icons">email</i></span>
                <div>
                    <span class="ff-contact-card-label">Email</span>
                    <div class="ff-contact-card-val">
                        <a href="mailto:{{ website()->email ?? '' }}">{{ website()->email ?? '' }}</a>
                    </div>
                </div>
            </div>

            <div class="ff-contact-card">
                <span class="ff-contact-icon"><i class="material-icons">location_on</i></span>
                <div>
                    <span class="ff-contact-card-label">Address</span>
                    <div class="ff-contact-card-val">{{ website()->address ?? '' }}</div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="ff-contact-panel">
                    <h2>Our Location</h2>
                    <div class="ff-contact-map">
                        {!! website()->google_map ?? '' !!}
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="ff-contact-panel">
                    <h2>Send Us a Message</h2>
                    <form action="{{ route('contuct_form') }}" method="post" class="ff-contact-form">
                        @csrf
                        <div class="form-group mb-3">
                            <label>Your Name <span class="text-danger">*</span></label>
                            <input type="text" required name="name" class="form-control" placeholder="Your Name">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Your Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" required placeholder="Your Email">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Your Phone <span class="text-danger">*</span></label>
                                    <input type="text" required name="phone" class="form-control" placeholder="01XXXXXXXXX">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="exampleFormControlTextarea1">Message <span class="text-danger">*</span></label>
                            <textarea required name="message" class="form-control" placeholder="Write your message..." id="exampleFormControlTextarea1" rows="4"></textarea>
                        </div>

                        <button type="submit" class="ff-contact-submit">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('js')
@endpush

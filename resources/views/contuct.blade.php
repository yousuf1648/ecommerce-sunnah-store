@extends('layouts.frontend.app')

@section('title')
	{{$title}}
@endsection

@section('meta')

   <meta name='subject' content='ecommerce's subject'>
      <meta name='title' content='{{$title}} : {{ config('app.name') }}'>
      <meta name='description' content='@if (isset(website()->meta_tag)) {{website()->meta_tag}} @endif'>
      <meta name='keywords' content='@if (isset(website()->meta_keyword)) {{website()->meta_keyword}} @endif'>
      <meta name='copyright' content='websolutionbd24.com'>
      <meta name='author' content='yousuf1648|websolutionbd24.com'>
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
            <li><a href="">Contact Us</a></li>
        </ul>
    </div>
</section>

<div class="info-page p-tb-15">
    <div class="container body">
        <div class="">
            <div class="row m-tb-30">
                <div class="col-md-4">
                    <div class="c-card ws-box">
                        <div class="ic">
                            <a href="javascript:void()"><i class="material-icons">phone</i></a>
                        </div>
                        <div class="each-card-text">
                            <label class="label">Contact Us (10 AM - 7 PM)</label>
                            <span class="blurb">
                                {!!website()->phone!!}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="c-card ws-box">
                        <div class="ic">
                            <a href="mailto:{{website()->email}}"><i class="material-icons">email</i></a>
                        </div>
                        <div class="each-card-text">
                            <label class="label">Email</label>
                            <span class="blurb">{{website()->email}}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="c-card ws-box">
                        <div class="ic">
                            <a href="mailto:webteam@startechbd.com"><i class="material-icons">map</i></a>
                        </div>
                        <div class="each-card-text">
                            <label class="label">Address</label>
                            <span class="blurb">{{website()->address}}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="showroom">
                <div class="address">
                    <div class="address-inner d-block p-0 m-tb-15">
                        <div class="row">
                            
                            <div class="col-md-6">
                                <div class="contact-map">
                                    {!!website()->google_map!!}
                                </div>
                                <br>
                            </div>

                            <div class="col-md-6">
                                <h2 class="title">Send Us a Massage</h2>
                                <div class="contact-form">
                                        <form action="{{ route('contuct_form') }}" method="post">
                                            @csrf
                                            
                                            <div class="form-group mb-3">
                                                <label>Your Name</label>
                                                <input type="text" required name="name" class="form-control" placeholder="Your Name *">
                                                <div class="border"></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Your Email</label>
                                                        <input type="email" name="email" class="form-control" required placeholder="Your Email *">
                                                        <div class="border"></div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Your Phone</label>
                                                        <input type="text" required name="phone" class="form-control" placeholder="Your Phone  *">
                                                        <div class="border"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label for="form-message">Message</label>
                                                <textarea required  name="message" class="form-control" placeholder="Write your message  *" id="exampleFormControlTextarea1" rows="3"></textarea>
                                            </div>
                                            <input type="submit" class="btn btn-primary btn-lg" value="Send">
                                        </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>


@endsection

@push('js')


@endpush
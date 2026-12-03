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
            <li><a href="">{{$title}}</a></li>
        </ul>
    </div>
</section>

<section class="info-page p-tb-15">
    <div class="container content m-auto">
        <style>
            .priv-pol h1 {
                margin-bottom: 5px;
                font-size: 20px;
                font-weight: 700;
                color: #01132d;
                line-height: 35px;
            }
            .priv-pol hr {
                background-color: #d6d6d6;
                border: none;
                height: 1px;
            }
            .priv-pol .pp-desc {
                margin-top: 20px;
            }
            .priv-pol h2 {
                font-size: 18px;
                color: #01132d;
                line-height: 30px;
                margin-top: 25px;
            }
            .priv-pol ul li {
                color: #01132d;
                margin-bottom: 0px;
                line-height: 24.5px;
                font-size: 14px;
                list-style-type: circle;
            }
            .priv-pol .nb {
                text-align: center;
                border-top: 1px solid #d6d6d6;
                color: #01132d;
                margin-top: 48px;
            }
            .priv-pol .nb a {
                line-height: 25px;
            }
            .priv-pol .nb h3 {
                font-size: 18px;
                margin-top: 20px;
                line-height: 30px;
            }
            .priv-pol .nb p {
                margin-bottom: 0px;
            }
        </style>
        <div class="priv-pol">
            <h1>{{$title}}</h1>
            <hr />
            <div class="pp-desc">
              {!!$policy->description!!}
            </div>
        </div>
    </div>
</section>

@endsection

@push('js')


@endpush
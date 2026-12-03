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
    <link rel="stylesheet" href="{{ asset('assets/css/policy.css') }}?v={{ filemtime(public_path('assets/css/policy.css')) }}">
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

<section class="ff-policy-page">
    <div class="container">
        <div class="ff-policy-card">
            <div class="ff-policy-head">
                <h1>{{ $title }}</h1>
            </div>
            <div class="ff-policy-body pp-desc">
                {!! $policy->description !!}
            </div>
        </div>
    </div>
</section>
@endsection

@push('js')
@endpush

@extends('layouts.frontend.app')

@section('title','Failed')

@section('meta')
@php
    $website = App\Website::get()->last();
@endphp
    <meta name='subject' content='ecommerce's subject'>
    <meta name='title' content='Failed || {{ config('app.name') }}'>
    <meta name='description' content='@if (isset($website->meta_tag)) {{$website->meta_tag}} @endif'>
    <meta name='keywords' content='@if (isset($website->meta_keyword)) {{$website->meta_keyword}} @endif'>
      
    <meta name='copyright' content='websolutionbd24.com'>
    <meta name='author' content='yousuf1648|websolutionbd24.com'>
@endsection

@push('css')

@endpush

@section('content')

<section class="p-tb-30">
    <div class="container">
        <div style="text-align: center">
             <h1>Sorry !! Payment Failed, Please try again later.</h1>
        </div>
        <br><br>
        <div style="text-align: center; color: red;">
            @if(isset($statusMessage))
               {{ $statusMessage }}
            @endif
        </div>
        <h3 style="text-align: center;"><a href="{{ route('home') }}">Continue Shopping</a></h3>
    </div>
</section>

@endsection

@push('js')


@endpush

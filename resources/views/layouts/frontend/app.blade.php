<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    {{-- for heder icon --}}
    <link rel="icon" type="image/png" sizes="192x192" href="{{ url(Storage::disk('public')->url('logo/favicon/'.website()->favicon)) }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ url(Storage::disk('public')->url('logo/favicon/'.website()->favicon)) }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ url(Storage::disk('public')->url('logo/favicon/'.website()->favicon)) }}">
    <link rel="shortcut icon" href="{{ url(Storage::disk('public')->url('logo/favicon/'.website()->favicon)) }}">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') : {{ config('app.name', 'Ecommerce') }}</title>
    {{-- for meta tag  --}}
    @yield('meta')

    {{-- for header link --}}
    @include('layouts.frontend.partial.head')
    
    {{-- for tostr js --}}
    <link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
  
    {{-- for css input --}}
    @stack('css')
    {!!website()->header_extra_code!!}
</head>
<body class="{{ Request::is('/') ? 'common-home' : '' }}">
    {!!website()->body_extra_code!!}
  
  @include('layouts.frontend.partial.header')
  @yield('content')
  @include('layouts.frontend.partial.footer')
  
  @include('layouts.frontend.partial.others')
  {{-- for footer link --}}
  @include('layouts.frontend.partial.foot')

  <script src="{{ asset('js/toastr.min.js') }}"></script>
  {!! Toastr::message() !!}
  <script>
      @if($errors->any())
          @foreach($errors->all() as $error)
                toastr.error('{{ $error }}','Error',{
                    closeButton:true,
                    progressBar:true,
                 });
          @endforeach
      @endif
  </script>

@stack('js')

</body>
</html>


<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <?php 
      $website = App\Website::get()->last();
    ?>
    {{-- for heder icon --}}
  @if (isset($website->favicon))
    <link rel="shortcut icon" href="{{ Storage::disk('public')->url('logo/favicon/'.$website->favicon) }}" />
  @endif
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - {{ config('app.name', 'Laravel') }}</title>

    @include('layouts.backend.partial.head')
    <link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
    {{-- for css input --}}
    @stack('css')
</head>
<body class="sb-nav-fixed">
  @include('layouts.backend.partial.header')
  <div id="layoutSidenav">
      @include('layouts.backend.partial.sidebar')
      <div id="layoutSidenav_content">
          <main>
              <div class="container-fluid">
                  @yield('content')
              </div>
          </main>
          @include('layouts.backend.partial.footer')
      </div>
  </div>

  @include('layouts.backend.partial.foot')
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


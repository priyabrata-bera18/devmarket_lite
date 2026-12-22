<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

  <meta charset="UTF-8">

  <meta name="viewport"
    content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">

  <title>
    @yield('title', 'DevMarket Lite Admin')
  </title>

  {{-- Favicon --}}
  <link rel="icon"
    type="image/png"
    href="{{ asset('assets/images/favicon.png') }}?v=1">
  <link rel="apple-touch-icon" href="{{ asset('assets/images/favicon.png') }}?v=1">


  {{-- Google Font --}}
  <link rel="preconnect"
    href="https://fonts.googleapis.com">

  <link rel="preconnect"
    href="https://fonts.gstatic.com"
    crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">


  {{-- Bootstrap --}}
  <link rel="stylesheet"
    href="{{ asset('assets/bootstrap-5.3/css/bootstrap.min.css') }}">


  {{-- Font Awesome --}}
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


  {{-- Admin Dashboard CSS --}}
  <link rel="stylesheet"
    href="{{ asset('assets/css/adminCSS/admin-dashboard.css') }}">

  {{-- Toast CSS --}}
  <link rel="stylesheet"
    href="{{ asset('assets/css/toast.css') }}">

  {{-- Common Modal CSS --}}
  <link rel="stylesheet"
    href="{{ asset('assets/css/confirm-modal.css') }}">

  {{-- Global Signature Animated Loader CSS --}}
  <link rel="stylesheet"
    href="{{ asset('assets/css/global-loader.css') }}">


  {{-- Page Specific CSS --}}
  @stack('styles')

</head>


<body class="admin-app-body">

  {{-- Global Toast --}}
  @include('components.toast')

  {{-- Global Signature Animated Loader --}}
  @include('components.global-loader')

  {{-- Common Confirmation & Alert Modal --}}
  @include('components.confirm-modal')


  {{-- Admin Application --}}
  <div class="admin-app-wrapper">

    {{-- Common Sidebar --}}
    @include('admin.components.sidebar')

    {{-- Mobile Sidebar Backdrop Overlay --}}
    <div class="admin-sidebar-overlay" id="adminSidebarOverlay"></div>


    {{-- Main Area --}}
    <main class="admin-main-wrapper"
      id="adminMainContent">

      {{-- Common Topbar --}}
      @include('admin.components.topbar')


      {{-- Page Content --}}
      <div class="admin-content-inner">

        @yield('content')
      </div>
    </main>
  </div>

  {{-- Bootstrap JS --}}
  <script src="{{ asset('assets/bootstrap-5.3/js/bootstrap.bundle.min.js') }}"></script>

  {{-- Toast JS --}}
  <script src="{{ asset('assets/js/toast.js') }}"></script>

  {{-- Common Modal JS --}}
  <script src="{{ asset('assets/js/confirm-modal.js') }}"></script>

  {{-- Admin JS --}}
  <script src="{{ asset('assets/js/adminJS/admin.js') }}"></script>

  {{-- Admin Notifications Management JS --}}
  <script src="{{ asset('assets/js/adminJS/admin-notifications.js') }}"></script>

  {{-- Global Signature Animated Loader JS --}}
  <script src="{{ asset('assets/js/global-loader.js') }}"></script>

  {{-- Page Specific JS --}}
  @stack('scripts')

</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DevMarket Lite')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3/css/bootstrap.min.css') }}">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
    @stack('styles')

</head>

<body class="@yield('body_class')">

    <!-- Common Navbar -->
    @include('components.header')


    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- First Visit Currency & Region Onboarding Modal -->
    @include('components.currency-modal')

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/bootstrap-5.3/js/bootstrap.bundle.min.js') }}"></script>

    <!-- GSAP Animation Library & ScrollTrigger -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

    <!-- Multi-Currency Engine Script -->
    <script src="{{ asset('assets/js/currency.js') }}"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/js/index.js') }}"></script>
    @stack('scripts')

    <!-- Global Custom Cursor Elements -->
    <div class="dm-cursor-aura" id="dmCursorAura" aria-hidden="true"></div>
    <div class="dm-cursor-ring" id="dmCursorRing" aria-hidden="true"></div>
    <div class="dm-cursor-dot" id="dmCursorDot" aria-hidden="true"></div>

</body>

</html>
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
    <!-- Icon Fonts: Bootstrap Icons & FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/project-card.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/mobile-navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ai-assistant.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toast.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/confirm-modal.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/developer-notifications.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components/global-search.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/global-loader.css') }}">
    @stack('styles')

    <!-- Scripts via Vite (Laravel Echo, Pusher) -->
    @vite(['resources/js/app.js'])

    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}?v=1">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/favicon.png') }}?v=1">
    <link rel="stylesheet" href="{{ asset('assets/css/click-ripple.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('assets/css/skeleton-loader.css') }}?v=1">
</head>

<body class="@yield('body_class')">
    @include('components.announcement-banner')

    <!-- Global Toast Notifications -->
    @include('components.toast')

    <!-- Global Signature Animated Loader -->
    @include('components.global-loader')

    <!-- Common Confirmation & Alert Modal -->
    @include('components.confirm-modal')

    <!-- Common Navbar -->
    @include('components.header')


    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- Floating Mobile Bottom Navigation (Mobile Screens Only) -->
    @include('components.mobile-navbar')

    <!-- Floating DevMarket AI Marketplace Assistant -->
    @include('components.ai-assistant')

    <!-- Global Search & Command Palette -->
    @include('components.global-search')

    <!-- First Visit Currency & Region Onboarding Modal -->
    @include('components.currency-modal')

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/bootstrap-5.3/js/bootstrap.bundle.min.js') }}"></script>

    <!-- GSAP Animation Library & ScrollTrigger -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

    <!-- Multi-Currency Engine Script -->
    <script src="{{ asset('assets/js/currency.js') }}"></script>

    <!-- Global Toast Notification Script -->
    <script src="{{ asset('assets/js/toast.js') }}"></script>
    <script src="{{ asset('assets/js/wishlist.js') }}"></script>
    <script src="{{ asset('assets/js/click-ripple.js') }}?v=2" defer></script>
    <script src="{{ asset('assets/js/skeleton-loader.js') }}?v=1" defer></script>

    <!-- Common Confirmation & Alert Modal Script -->
    <script src="{{ asset('assets/js/confirm-modal.js') }}"></script>

    <!-- Developer Notifications Client Script -->
    <script src="{{ asset('assets/js/developer-notifications.js') }}"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/js/index.js') }}"></script>
    @stack('scripts')
    <script src="{{ asset('assets/js/global-search.js') }}"></script>
    <script src="{{ asset('assets/js/global-loader.js') }}"></script>
    <script src="{{ asset('assets/js/ai-assistant.js') }}"></script>

    <!-- Global Custom Cursor Elements -->
    <div class="dm-cursor-aura" id="dmCursorAura" aria-hidden="true"></div>
    <div class="dm-cursor-ring" id="dmCursorRing" aria-hidden="true"></div>
    <div class="dm-cursor-dot" id="dmCursorDot" aria-hidden="true"></div>

</body>

</html>

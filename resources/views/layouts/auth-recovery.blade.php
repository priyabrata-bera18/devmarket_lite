<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Account Recovery — DevMarket Lite')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toast.css') }}">
    @stack('styles')

    <link rel="stylesheet" href="{{ asset('assets/css/layouts/auth-recovery.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/global-loader.css') }}">
</head>

<body class="dm-auth-recovery-body @yield('body_class')">

    @include('components.toast')
    @include('components.global-loader')

    <!-- Minimal Distraction-Free Header -->
    <header class="dm-auth-recovery-header">
        <div class="container d-flex align-items-center justify-content-between gap-2">
            <a href="{{ route('home.index') }}" class="dm-auth-recovery-brand" aria-label="DevMarket Lite Home">
                <img src="{{ asset('assets/images/Logo-icon.png') }}" alt="DevMarket Lite Logo" class="dm-logo-icon">
                <span>DevMarket <span style="color:#6366f1;">Lite</span></span>
            </a>
            <span class="dm-auth-recovery-badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
                <span>Secure Account Recovery</span>
            </span>
        </div>
    </header>

    <!-- Main Recovery Content -->
    <main class="dm-auth-recovery-main">
        @yield('content')
    </main>

    <!-- Minimal Centered Footer -->
    <footer class="dm-auth-recovery-footer">
        <div class="container">
            &copy; 2026 DevMarket Lite. All rights reserved.
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/bootstrap-5.3/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/toast.js') }}"></script>
    <script src="{{ asset('assets/js/global-loader.js') }}"></script>
    @stack('scripts')

</body>

</html>

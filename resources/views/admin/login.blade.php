<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Portal Login - DevMarket Lite</title>
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 CSS -->
  <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3/css/bootstrap.min.css') }}">
  <!-- Dedicated Admin CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin.css') }}">
</head>

<body class="admin-auth-page">

  <!-- Ambient Watermark & Admin Background Branding Layer -->
  <div class="admin-watermark-layer" aria-hidden="true">
    <!-- Huge Centered DevMarket Lite Emblem & Typography Watermark -->
    <div class="admin-watermark-center">
      <div class="admin-watermark-icon-wrap">
        <img src="{{ asset('assets/images/DevMarket Lite Admin Panel Logo.png') }}" alt="" class="admin-watermark-img">
        <svg class="admin-watermark-svg-fallback" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
          <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
          <path d="M2 17l10 5 10-5"></path>
          <path d="M2 12l10 5 10-5"></path>
        </svg>
      </div>
      <div class="admin-watermark-text">DevMarket Lite</div>
    </div>

    <!-- Architectural Background Tech Watermarks -->
    <div class="admin-wm-code-symbol wm-code-left">&#123;&nbsp;&#47;&nbsp;&#125;</div>
    <div class="admin-wm-code-symbol wm-code-right">&lt;&nbsp;ADMIN&nbsp;&gt;</div>

    <!-- Floating Security & System Status Pills -->
    <div class="admin-floating-pill pill-top-left">
      <span class="pill-dot green"></span>
      <span class="pill-code">GATEKEEPER::ACTIVE</span>
    </div>
    <div class="admin-floating-pill pill-top-right">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
      </svg>
      <span class="pill-code">SSL 256-BIT ENCRYPTED</span>
    </div>
    <div class="admin-floating-pill pill-bottom-left">
      <span class="pill-code">CLUSTER: node-01.sg</span>
    </div>
    <div class="admin-floating-pill pill-bottom-right">
      <span class="pill-dot blue"></span>
      <span class="pill-code">AUTH PROTOCOL v2.4</span>
    </div>
  </div>

  <div class="admin-login-wrapper">
    <div class="admin-login-card">
      <!-- Admin Header -->
      <div class="admin-header">
        <!-- Official DevMarket Lite Admin Panel Logo -->
        <div class="admin-brand-logo-container">
          <img src="{{ asset('assets/images/DevMarket Lite Admin Panel Logo.png') }}" alt="DevMarket Lite Admin Panel" class="admin-brand-logo-img">
        </div>

        <p class="admin-subtitle">Enter your system administrator credentials to access the management portal.</p>
      </div>

      <!-- Session Alerts -->
      @if(session('failed'))
      <div class="admin-alert admin-alert-danger" role="alert">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="12" y1="8" x2="12" y2="12"></line>
          <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <span>{{ session('failed') }}</span>
      </div>
      @endif

      @if(session('success'))
      <div class="admin-alert admin-alert-success" role="alert">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
          <polyline points="22 4 12 14.01 9 11.01"></polyline>
        </svg>
        <span>{{ session('success') }}</span>
      </div>
      @endif

      <!-- Admin Login Form -->
      <form action="{{ route('admin.login.action') }}" method="POST">
        @csrf

        <!-- Username / Email Field -->
        <div class="mb-3">
          <label class="form-label-admin" for="email">Admin Email / Username <span class="required">*</span></label>
          <div class="admin-input-group">
            <span class="input-icon-left">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
            </span>
            <input type="text" name="email" id="email" class="admin-input @error('email') is-invalid @enderror" placeholder="admin@devmarket.com" value="{{ old('email') }}" required autofocus>
          </div>
          @error('email')
          <div class="invalid-feedback-custom">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="12" y1="8" x2="12" y2="12"></line>
              <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>{{ $message }}</span>
          </div>
          @enderror
        </div>

        <!-- Password Field -->
        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label-admin m-0" for="password">Security Password <span class="required">*</span></label>
          </div>
          <div class="admin-input-group">
            <span class="input-icon-left">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
              </svg>
            </span>
            <input type="password" name="password" id="password" class="admin-input has-right-icon @error('password') is-invalid @enderror" placeholder="••••••••••••" required>
            <button type="button" class="input-icon-right" id="togglePasswordBtn" title="Toggle Password Visibility">
              <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
              </svg>
            </button>
          </div>
          @error('password')
          <div class="invalid-feedback-custom">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="12" y1="8" x2="12" y2="12"></line>
              <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>{{ $message }}</span>
          </div>
          @enderror
        </div>

        <!-- Remember Admin Session Checkbox & Forgot Password Link -->
        <div class="admin-session-row">
          <label class="admin-checkbox-wrapper" for="remember">
            <input type="checkbox" name="remember" id="remember" class="admin-checkbox-input">
            <span class="admin-checkbox-label">Keep me authenticated</span>
          </label>
          <a href="#" class="admin-forgot-link" title="Contact root administrator for access recovery">
            Forgot Password?
          </a>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-admin-submit">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
            <polyline points="10 17 15 12 10 7"></polyline>
            <line x1="15" y1="12" x2="3" y2="12"></line>
          </svg>
          Authenticate & Login
        </button>

        <!-- Footer Encrypted Security Badge -->
        <div class="admin-footer-security">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
          </svg>
          Protected by 256-Bit SSL Encrypted Gatekeeper
        </div>

        <!-- Back to Main Website Link -->
        <div class="admin-back-website-wrap">
          <a href="{{ route('home.index') ?? url('/') }}" class="admin-back-website-link">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M19 12H5"></path>
              <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Back to main website</span>
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Password Visibility Toggle Script -->
  <script>
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePasswordBtn.addEventListener('click', function() {
      const isPassword = passwordInput.type === 'password';
      passwordInput.type = isPassword ? 'text' : 'password';

      if (isPassword) {
        eyeIcon.innerHTML = `
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            `;
      } else {
        eyeIcon.innerHTML = `
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
            `;
      }
    });
  </script>

</body>

</html>
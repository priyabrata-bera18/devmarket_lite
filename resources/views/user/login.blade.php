<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In - DevMarket Lite</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3/css/bootstrap.min.css') }}">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="auth-page">

  {{-- Top Navigation Header --}}
  @include('components.header')

  {{-- Big Faded Ambient Coding Watermark Layer (Behind Card) --}}
  <div class="coding-watermark-layer" aria-hidden="true">
    <div class="watermark-symbol sym-bracket-left">&#123;</div>
    <div class="watermark-symbol sym-bracket-right">&#125;</div>
    <div class="watermark-symbol sym-tag">&lt;&gt;</div>
    <div class="watermark-symbol sym-slash">&#47;&#47;</div>
    <div class="watermark-binary-stream">01000100 01100101 01110110 01001101 01100001 01110010 01101011 01100101 01110100</div>
  </div>

  {{-- Floating Interactive Tech Badges Layer (Auth & Security Themed for Login) --}}
  <div class="floating-tech-badges-layer" aria-hidden="true">
    <div class="code-glyph-badge glyph-top-left">
      <div class="glyph-icon-box">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        </svg>
      </div>
      <span>auth.verify(token)</span>
    </div>

    <div class="code-glyph-badge glyph-top-right">
      <span class="glyph-token-var">const</span>
      <span class="glyph-token-key">session</span>
      <span class="glyph-token-op">=</span>
      <span class="glyph-token-val">'authorized'</span>;
    </div>

    <div class="code-glyph-badge glyph-mid-left">
      <div class="glyph-icon-box glyph-git-box">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
        </svg>
      </div>
      <span>vault: <strong>256-bit</strong></span>
    </div>

    <div class="code-glyph-badge glyph-mid-right">
      <span class="glyph-prompt">$</span>
      <span>devmarket pull --latest</span>
    </div>

    <div class="code-glyph-badge glyph-bottom-left">
      <span class="glyph-token-fn">status</span>
      <span class="glyph-arrow">=&gt;</span>
      <span class="badge-status-dot"></span>
      <span class="glyph-accent-green">200 Authorized</span>
    </div>

    <div class="code-glyph-badge glyph-bottom-right">
      <div class="glyph-icon-box">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <polyline points="16 18 22 12 16 6"></polyline>
          <polyline points="8 6 2 12 8 18"></polyline>
        </svg>
      </div>
      <span>workspace: <code>synced</code></span>
    </div>
  </div>

  {{-- Main Content Wrapper (Clears Fixed Header & Fits 100vh on Desktop) --}}
  <div class="auth-main-wrapper">
    <div class="auth-container">
      <!-- Left Hero Section - Ultra Clean, Light & Spacious Developer Gateway -->
      <div class="auth-left-hero clean-hero-light">
        <div class="hero-top-block">
          <!-- Brand Logo with DevMarket Lite Icon & Light Pulse Badge -->
          <div class="d-flex align-items-center justify-content-between mb-3">
            <a href="{{ route('home.index') }}" class="brand-logo" aria-label="DevMarket Lite Home">
              <img src="{{ asset('assets/images/Logo-icon.png') }}" alt="DevMarket Lite Logo Icon" class="auth-brand-logo-icon">
              <div class="brand-title">DevMarket <span>Lite</span></div>
            </a>
            <span class="hero-light-tag">
              <span class="pulse-dot"></span> Secure Cloud
            </span>
          </div>

          <!-- Clean Headline & Subtitle -->
          <div class="hero-body mb-3">
            <h1 class="hero-headline">Welcome Back to Your <span class="hero-text-glow">Developer Hub</span></h1>
            <p class="hero-subtitle">Access your verified scripts, instant source code licenses, and active project repositories.</p>
          </div>

          <!-- Light Frosted Glass Developer Console (Airy & Modern) -->
          <div class="light-code-card">
            <div class="light-code-header">
              <div class="ide-traffic-dots">
                <span class="ide-dot dot-red"></span>
                <span class="ide-dot dot-yellow"></span>
                <span class="ide-dot dot-green"></span>
              </div>
              <div class="light-code-tab">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <polyline points="16 18 22 12 16 6"></polyline>
                  <polyline points="8 6 2 12 8 18"></polyline>
                </svg>
                <span>workspace.ts</span>
              </div>
              <span class="light-status-tag">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                Active
              </span>
            </div>

            <div class="light-code-body">
              <div class="code-line"><span class="c-keyword">import</span> <span class="c-var">{ session }</span> <span class="c-keyword">from</span> <span class="c-string">'@devmarket/auth'</span>;</div>
              <div class="code-line mt-1"><span class="c-keyword">await</span> session.<span class="c-fn">syncWorkspace</span>({</div>
              <div class="code-line ps-3"><span class="c-property">license:</span> <span class="c-accent-green">'verified_active'</span>,</div>
              <div class="code-line ps-3"><span class="c-property">repos:</span> [<span class="c-cyan">'ai-saas-starter'</span>, <span class="c-cyan">'api-core'</span>]</div>
              <div class="code-line">});</div>
            </div>
          </div>
        </div>

        <!-- Clean, Lightweight Trust Features (No heavy boxes) -->
        <div class="hero-clean-perks">
          <div class="clean-perk-item">
            <div class="perk-icon-circle">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
              </svg>
            </div>
            <span>256-Bit SSL Protected Cloud Session</span>
          </div>

          <div class="clean-perk-item">
            <div class="perk-icon-circle">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="16 18 22 12 16 6"></polyline>
                <polyline points="8 6 2 12 8 18"></polyline>
              </svg>
            </div>
            <span>Instant Repo & License Key Synchronization</span>
          </div>

          <div class="clean-perk-item">
            <div class="perk-icon-circle">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
            </div>
            <span>100% Clean Verified Code Delivery</span>
          </div>
        </div>
      </div>

      <!-- Right Form Section with Translucent Glassmorphism & Modern Dev Icons -->
      <div class="auth-right-form auth-glass-panel">
        <!-- Floating Modern Developer Ambient Icons -->
        <div class="form-ambient-dev-layer" aria-hidden="true">
          <div class="form-dev-icon fdi-code" title="Code">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="16 18 22 12 16 6"></polyline>
              <polyline points="8 6 2 12 8 18"></polyline>
            </svg>
          </div>
          <div class="form-dev-icon fdi-git" title="Git Branch">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="6" y1="3" x2="6" y2="15"></line>
              <circle cx="18" cy="6" r="3"></circle>
              <circle cx="6" cy="18" r="3"></circle>
              <path d="M18 9a9 9 0 0 1-9 9"></path>
            </svg>
          </div>
          <div class="form-dev-icon fdi-terminal" title="Terminal">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="4 17 10 11 4 5"></polyline>
              <line x1="12" y1="19" x2="20" y2="19"></line>
            </svg>
          </div>
          <div class="form-dev-icon fdi-database" title="Database">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
              <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
              <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
            </svg>
          </div>
          <div class="form-dev-icon fdi-shield" title="Security Vault">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
          </div>
          <div class="form-dev-icon fdi-cpu" title="Engine Core">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect>
              <rect x="9" y="9" width="6" height="6"></rect>
              <line x1="9" y1="1" x2="9" y2="4"></line>
              <line x1="15" y1="1" x2="15" y2="4"></line>
              <line x1="9" y1="20" x2="9" y2="23"></line>
              <line x1="15" y1="20" x2="15" y2="23"></line>
            </svg>
          </div>
        </div>

        <div class="form-header">
          <div class="form-dev-header-badge">
            <div class="dev-badge-icon-wrap">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="16 18 22 12 16 6"></polyline>
                <polyline points="8 6 2 12 8 18"></polyline>
              </svg>
            </div>
            <span>Account Access</span>
          </div>
          <h2 class="form-title">Welcome Back</h2>
          <p class="form-subtitle">Enter your credentials to access your account.</p>
        </div>

        @if(session('success'))
        <div class="alert alert-success py-2 mb-3" style="font-size: 0.85rem;">{{ session('success') }}</div>
        @elseif(session('failed'))
        <div class="alert alert-danger py-2 mb-3" style="font-size: 0.85rem;">{{ session('failed') }}</div>
        @endif

        <form action="{{ route('login.action') }}" method="POST">
          @csrf

          <!-- Email Address -->
          <div class="auth-field-row">
            <label class="form-label-custom" for="email">Email Address <span class="required">*</span></label>
            <div class="custom-input-group">
              <span class="input-icon-left">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                  <polyline points="22,6 12,13 2,6"></polyline>
                </svg>
              </span>
              <input type="email" name="email" id="email" class="custom-input @error('email') is-invalid @enderror" placeholder="john@example.com" value="{{ old('email') }}" required autocomplete="email">
            </div>
            @error('email')
            <span class="invalid-feedback-custom">{{ $message }}</span>
            @enderror
          </div>

          <!-- Password -->
          <div class="auth-field-row">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label class="form-label-custom m-0" for="password">Password <span class="required">*</span></label>
              <a href="{{ route('password.request') }}" class="forgot-pass-link">Forgot Password?</a>
            </div>
            <div class="custom-input-group">
              <span class="input-icon-left">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
              </span>
              <input type="password" name="password" id="password" class="custom-input has-right-icon @error('password') is-invalid @enderror" placeholder="••••••••••••" required autocomplete="current-password">
              <button type="button" class="input-icon-right" id="togglePasswordBtn" aria-label="Toggle password visibility">
                <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                  <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>
              </button>
            </div>
            @error('password')
            <span class="invalid-feedback-custom">{{ $message }}</span>
            @enderror
          </div>

          <!-- Remember Me Checkbox -->
          <div class="auth-field-row mb-3">
            <div class="custom-checkbox-wrapper">
              <input type="checkbox" name="remember" id="remember" class="custom-checkbox-input">
              <label for="remember" class="custom-checkbox-label">
                Remember me on this device
              </label>
            </div>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn-submit-glow">
            Sign In
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </button>

          <!-- Divider -->
          <div class="auth-divider-wrap">
            <span class="auth-divider-line"></span>
            <span class="auth-divider-text">or continue with</span>
            <span class="auth-divider-line"></span>
          </div>

          <!-- Social Login Buttons Grid (Google & Apple) -->
          <div class="social-login-grid">
            <a href="{{ route('google.redirect') }}" class="btn-social-auth btn-social-google" id="googleLoginBtn" aria-label="Sign in with Google">
              <svg width="18" height="18" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z" />
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.36 24 12 24z" />
                <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.19 0 10.04 0 12s.45 3.81 1.25 5.42l4.03-3.15z" />
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.36 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z" />
              </svg>
              <span>Google</span>
            </a>

            <!-- <a href="#" class="btn-social-auth btn-social-apple" id="appleLoginBtn" aria-label="Sign in with Apple">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 6.38c.62-.75 1.04-1.8 0.93-2.85-.9.04-1.99.6-2.61 1.34-.55.63-.99 1.66-.88 2.69.99.08 2.01-.51 2.56-1.18z" />
              </svg>
              <span>Apple</span>
            </a> -->
          </div>

          <!-- Footer Sign Up -->
          <div class="auth-footer-link">
            Don't have an account? <a href="{{ route('user.register') }}">Create an Account</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (for Header Dropdown & Navbar Toggler) -->
  <script src="{{ asset('assets/bootstrap-5.3/js/bootstrap.bundle.min.js') }}"></script>

  <!-- JS Script for Toggle Password -->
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
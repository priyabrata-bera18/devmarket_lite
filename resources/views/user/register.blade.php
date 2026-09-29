<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create an Account - DevMarket Lite</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3/css/bootstrap.min.css') }}">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

  <!-- 2-Step OTP Registration & Transition Styles -->
  <style>
    /* Stepper Progress Indicator */
    .auth-stepper-wrap {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      padding-bottom: 1.1rem;
      margin-bottom: 1.25rem;
      border-bottom: 1px solid rgba(226, 232, 240, 0.75);
    }

    .auth-step-item {
      display: flex;
      align-items: center;
      gap: 0.45rem;
      color: var(--text-muted, #64748b);
      font-size: 0.8rem;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .auth-step-item .step-indicator-pill {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: #f1f5f9;
      border: 1.5px solid #cbd5e1;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--text-secondary, #475569);
      transition: all 0.3s ease;
    }

    .auth-step-item .step-check-icon {
      display: none;
    }

    .auth-step-item.active {
      color: var(--accent-indigo, #4f46e5);
    }

    .auth-step-item.active .step-indicator-pill {
      background: var(--accent-gradient, linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%));
      border-color: transparent;
      color: #ffffff;
      box-shadow: 0 2px 10px rgba(79, 70, 229, 0.32);
    }

    .auth-step-item.completed {
      color: #059669;
    }

    .auth-step-item.completed .step-indicator-pill {
      background: #ecfdf5;
      border-color: #10b981;
      color: #10b981;
    }

    .auth-step-item.completed .step-number {
      display: none;
    }

    .auth-step-item.completed .step-check-icon {
      display: flex;
    }

    .auth-step-divider {
      color: #cbd5e1;
      display: flex;
      align-items: center;
    }

    /* Multi-step panes & transition */
    .step-pane {
      transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .step-pane.step-hidden {
      display: none !important;
      opacity: 0;
      transform: translateY(8px);
    }

    .step-pane.step-active {
      display: block;
      opacity: 1;
      transform: translateY(0);
      animation: stepFadeIn 0.35s ease forwards;
    }

    @keyframes stepFadeIn {
      from {
        opacity: 0;
        transform: translateY(8px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Step 2: Email OTP Header & Badge */
    .otp-mail-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .otp-icon-pulse {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: linear-gradient(135deg, rgba(79, 70, 229, 0.1) 0%, rgba(124, 58, 237, 0.12) 100%);
      border: 1px solid rgba(79, 70, 229, 0.22);
      color: var(--accent-indigo, #4f46e5);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 16px rgba(79, 70, 229, 0.1);
    }

    .otp-email-chip {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 0.32rem 0.85rem;
      margin-top: 0.5rem;
      font-size: 0.84rem;
      color: var(--text-primary, #0f172a);
    }

    .btn-change-email {
      background: none;
      border: none;
      color: var(--accent-indigo, #4f46e5);
      font-size: 0.76rem;
      font-weight: 600;
      padding: 0;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      text-decoration: underline;
      text-underline-offset: 2px;
      transition: color 0.2s ease;
    }

    .btn-change-email:hover {
      color: var(--accent-purple, #7c3aed);
    }

    /* Trust & Expiry Notice */
    .otp-info-card {
      background: rgba(248, 250, 252, 0.85);
      border: 1px solid rgba(226, 232, 240, 0.8);
      border-left: 3px solid var(--accent-indigo, #4f46e5);
      border-radius: 8px;
      padding: 0.65rem 0.85rem;
      font-size: 0.78rem;
      color: var(--text-secondary, #475569);
    }

    .otp-info-title {
      color: var(--text-primary, #0f172a);
      font-size: 0.8rem;
    }

    .otp-info-sub {
      color: var(--text-muted, #64748b);
      font-size: 0.74rem;
    }

    /* 6-Digit OTP Boxes */
    .otp-boxes-group {
      display: flex;
      justify-content: center;
      gap: 0.55rem;
    }

    .otp-box {
      width: 46px;
      height: 52px;
      text-align: center;
      font-size: 1.35rem;
      font-weight: 700;
      border-radius: 10px;
      border: 1.5px solid var(--input-border, #cbd5e1);
      background: var(--input-bg, #f8fafc);
      color: var(--text-primary, #0f172a);
      transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      outline: none;
      font-family: inherit;
      -moz-appearance: textfield;
    }

    .otp-box::-webkit-outer-spin-button,
    .otp-box::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    .otp-box:focus {
      border-color: var(--accent-indigo, #4f46e5);
      background: #ffffff;
      box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.14);
      transform: translateY(-2px);
    }

    .otp-box.filled {
      border-color: var(--accent-indigo, #4f46e5);
      background: #ffffff;
      color: var(--accent-indigo, #4f46e5);
    }

    .otp-box.is-invalid {
      border-color: #ef4444 !important;
      background: #fef2f2 !important;
      box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }

    .otp-validation-msg {
      color: #ef4444;
      font-size: 0.78rem;
      font-weight: 600;
    }

    .otp-boxes-group.shake-error {
      animation: otpShake 0.4s ease-in-out;
    }

    @keyframes otpShake {

      0%,
      100% {
        transform: translateX(0);
      }

      20%,
      60% {
        transform: translateX(-7px);
      }

      40%,
      80% {
        transform: translateX(7px);
      }
    }

    /* Resend Section */
    .otp-resend-wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
    }

    .btn-resend-otp {
      background: none;
      border: none;
      color: var(--accent-indigo, #4f46e5);
      font-weight: 700;
      font-size: 0.83rem;
      cursor: pointer;
      padding: 0;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      transition: all 0.2s ease;
    }

    .btn-resend-otp:hover:not(:disabled) {
      color: var(--accent-purple, #7c3aed);
      text-decoration: underline;
    }

    .btn-resend-otp:disabled {
      color: var(--text-muted, #64748b);
      cursor: not-allowed;
      opacity: 0.75;
    }

    .resend-countdown-badge {
      font-variant-numeric: tabular-nums;
      font-weight: 600;
    }

    /* Secondary Back Button */
    .btn-back-step {
      background: none;
      border: none;
      color: var(--text-muted, #64748b);
      font-size: 0.82rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      cursor: pointer;
      padding: 0.4rem 0.8rem;
      border-radius: 6px;
      transition: all 0.2s ease;
    }

    .btn-back-step:hover {
      color: var(--text-primary, #0f172a);
      background: rgba(241, 245, 249, 0.8);
    }

    /* Success Card */
    .registration-success-card {
      animation: stepFadeIn 0.4s ease forwards;
    }

    .success-icon-badge {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: #ffffff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 10px 25px rgba(16, 185, 129, 0.35);
      margin-bottom: 1.25rem;
    }

    /* Mobile Responsiveness */
    @media (max-width: 480px) {
      .otp-boxes-group {
        gap: 0.35rem;
      }

      .otp-box {
        width: 40px;
        height: 48px;
        font-size: 1.15rem;
      }

      .auth-stepper-wrap {
        gap: 0.45rem;
        padding-bottom: 0.85rem;
        margin-bottom: 1rem;
      }

      .auth-step-item {
        font-size: 0.74rem;
      }

      .auth-step-item .step-indicator-pill {
        width: 24px;
        height: 24px;
        font-size: 0.7rem;
      }
    }

    @media (max-width: 360px) {
      .otp-boxes-group {
        gap: 0.25rem;
      }

      .otp-box {
        width: 36px;
        height: 44px;
        font-size: 1.05rem;
      }
    }
  </style>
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

  {{-- Floating Interactive Tech Badges Layer (Elevated Above Card on Desktop) --}}
  <div class="floating-tech-badges-layer" aria-hidden="true">
    <div class="code-glyph-badge glyph-top-left">
      <div class="glyph-icon-box">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <polyline points="16 18 22 12 16 6"></polyline>
          <polyline points="8 6 2 12 8 18"></polyline>
        </svg>
      </div>
      <span>&lt;DevMarket /&gt;</span>
    </div>

    <div class="code-glyph-badge glyph-top-right">
      <span class="glyph-token-var">const</span>
      <span class="glyph-token-key">engine</span>
      <span class="glyph-token-op">=</span>
      <span class="glyph-token-val">'production-ready'</span>;
    </div>

    <div class="code-glyph-badge glyph-mid-left">
      <div class="glyph-icon-box glyph-git-box">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <line x1="6" y1="3" x2="6" y2="15"></line>
          <circle cx="18" cy="6" r="3"></circle>
          <circle cx="6" cy="18" r="3"></circle>
          <path d="M18 9a9 9 0 0 1-9 9"></path>
        </svg>
      </div>
      <span>git: <strong>main*</strong></span>
    </div>

    <div class="code-glyph-badge glyph-mid-right">
      <span class="glyph-prompt">$</span>
      <span>npm install @dev/templates</span>
    </div>

    <div class="code-glyph-badge glyph-bottom-left">
      <span class="glyph-token-fn">async</span>
      <span class="glyph-token-key">deploy</span>()
      <span class="glyph-arrow">=&gt;</span>
      <span class="badge-status-dot"></span>
      <span class="glyph-accent-green">200 OK</span>
    </div>

    <div class="code-glyph-badge glyph-bottom-right">
      <div class="glyph-icon-box">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <polyline points="4 17 10 11 4 5"></polyline>
          <line x1="12" y1="19" x2="20" y2="19"></line>
        </svg>
      </div>
      <span>terminal: <code>ready</code></span>
    </div>
  </div>

  {{-- Main Content Wrapper (Clears Fixed Header & Fits 100vh on Desktop) --}}
  <div class="auth-main-wrapper">
    <div class="auth-container">
      <!-- Left Hero Section - Ultra-Modern Developer Showcase -->
      <div class="auth-left-hero">
        <div>
          <!-- Brand Logo with Official DevMarket Lite Icon & Live Badge -->
          <div class="d-flex align-items-center justify-content-between mb-2">
            <a href="{{ route('home.index') }}" class="brand-logo" aria-label="DevMarket Lite Home">
              <img src="{{ asset('assets/images/Logo-icon.png') }}" alt="DevMarket Lite Logo Icon" class="auth-brand-logo-icon">
              <div class="brand-title">DevMarket <span>Lite</span></div>
            </a>
            <span class="hero-live-badge">
              <span class="pulse-dot"></span> Verified Platform
            </span>
          </div>

          <!-- Hero Headline & Subtitle -->
          <div class="hero-body">
            <h1 class="hero-headline">The Modern Marketplace for <span class="hero-text-glow">Software Developers</span></h1>
            <p class="hero-subtitle">Buy & sell production-ready source code, SaaS boilerplates, and turn-key software projects with instant delivery.</p>
          </div>

          <!-- Ultra-Modern Dark Glass IDE Showcase Card -->
          <div class="modern-ide-showcase">
            <!-- IDE Window Header -->
            <div class="ide-window-header">
              <div class="ide-traffic-dots">
                <span class="ide-dot dot-red"></span>
                <span class="ide-dot dot-yellow"></span>
                <span class="ide-dot dot-green"></span>
              </div>
              <div class="ide-tab-pill">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <polyline points="16 18 22 12 16 6"></polyline>
                  <polyline points="8 6 2 12 8 18"></polyline>
                </svg>
                <span>SaasStarter_Pro.ts</span>
              </div>
              <div class="ide-verified-tag">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>Tested Clean</span>
              </div>
            </div>

            <!-- Code Editor Preview Snippet -->
            <div class="ide-code-body">
              <div class="code-row"><span class="c-keyword">export const</span> <span class="c-var">SoftwarePackage</span> <span class="c-operator">=</span> <span class="c-brace">{</span></div>
              <div class="code-row ps-3"><span class="c-property">title:</span> <span class="c-string">'AI SaaS Boilerplate Pro'</span>,</div>
              <div class="code-row ps-3"><span class="c-property">stack:</span> [<span class="c-cyan">'Laravel 12'</span>, <span class="c-cyan">'Vue 3'</span>, <span class="c-cyan">'Stripe'</span>],</div>
              <div class="code-row ps-3"><span class="c-property">delivery:</span> <span class="c-accent-green">'Instant ZIP + Repo'</span>,</div>
              <div class="code-row"><span class="c-brace">}</span>;</div>
            </div>

            <!-- Nested Glassmorphic Marketplace Sales Pill -->
            <div class="ide-sales-floating-pill">
              <div class="sales-pill-left">
                <div class="sales-project-icon">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                    <polyline points="2 17 12 22 22 17"></polyline>
                    <polyline points="2 12 12 17 22 12"></polyline>
                  </svg>
                </div>
                <div>
                  <div class="sales-project-title">AI Fullstack Starter</div>
                  <div class="sales-project-meta">⭐ 4.9 &bull; 240+ Sales</div>
                </div>
              </div>
              <div class="sales-pill-price">$149</div>
            </div>
          </div>

          <!-- Live Metrics & Trust Counter Grid -->
          <div class="hero-metrics-grid">
            <div class="metric-item">
              <div class="metric-number">4,800+</div>
              <div class="metric-label">Verified Scripts</div>
            </div>
            <div class="metric-divider"></div>
            <div class="metric-item">
              <div class="metric-number">$350K+</div>
              <div class="metric-label">Dev Payouts</div>
            </div>
            <div class="metric-divider"></div>
            <div class="metric-item">
              <div class="metric-number">99.8%</div>
              <div class="metric-label">Satisfaction</div>
            </div>
          </div>
        </div>

        <!-- Bottom Feature Badges Group -->
        <div class="feature-badges-group">
          <div class="feature-pill">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
            100% Verified Code
          </div>
          <div class="feature-pill">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
            </svg>
            Instant Delivery
          </div>
          <div class="feature-pill">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            10,000+ Devs
          </div>
        </div>
      </div>

      <!-- Right Form Section -->
      <div class="auth-right-form">
        @php
        $initialStep = 1;
        $hasErrors = isset($errors) && is_object($errors) && method_exists($errors, 'has');
        if (session('account_created')) {
        $initialStep = 4;
        } elseif (($hasErrors && ($errors->has('password') || $errors->has('password_confirmation') || $errors->has('image'))) || session('otp_verified')) {
        $initialStep = 3;
        } elseif (($hasErrors && $errors->has('otp')) || session('otp_error') || session('otp_sent') || session('registration_otp')) {
        $initialStep = 2;
        }
        @endphp

        <!-- Elegant Minimal Progress Stepper (3-Step Flow) -->
        <div class="auth-stepper-wrap" id="registrationStepper">
          <div class="auth-step-item {{ $initialStep === 1 ? 'active' : ($initialStep > 1 ? 'completed' : '') }}" id="stepperStep1">
            <div class="step-indicator-pill">
              <span class="step-number">1</span>
              <span class="step-check-icon">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </span>
            </div>
            <span class="step-label">Account Details</span>
          </div>

          <div class="auth-step-divider">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
          </div>

          <div class="auth-step-item {{ $initialStep === 2 ? 'active' : ($initialStep > 2 ? 'completed' : '') }}" id="stepperStep2">
            <div class="step-indicator-pill">
              <span class="step-number">2</span>
              <span class="step-check-icon">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </span>
            </div>
            <span class="step-label">Verify Email</span>
          </div>

          <div class="auth-step-divider">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
          </div>

          <div class="auth-step-item {{ $initialStep === 3 ? 'active' : ($initialStep > 3 ? 'completed' : '') }}" id="stepperStep3">
            <div class="step-indicator-pill">
              <span class="step-number">3</span>
              <span class="step-check-icon">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </span>
            </div>
            <span class="step-label">Complete Profile</span>
          </div>
        </div>

        <div id="authAlertArea">
          @if(session('success') && !session('account_created'))
          <div class="alert alert-success py-2 mb-3" style="font-size: 0.85rem;" id="serverSuccessAlert">{{ session('success') }}</div>
          @elseif(session('failed'))
          <div class="alert alert-danger py-2 mb-3" style="font-size: 0.85rem;" id="serverFailedAlert">{{ session('failed') }}</div>
          @endif
        </div>

        <!-- STEP 1: ACCOUNT DETAILS FORM -->
        <form action="{{ route('user.store') }}" method="POST" id="step1Form">
          @csrf
          <div class="step-pane {{ $initialStep === 1 ? 'step-active' : 'step-hidden' }}" id="registrationStep1">
            <div class="form-header">
              <h2 class="form-title">Create an Account</h2>
              <p class="form-subtitle">Join developers and buyers building and discovering great software.</p>
            </div>

            <!-- Role Selection -->
            <div class="auth-field-row">
              <label class="form-label-custom">Select Your Role <span class="required">*</span></label>
              <div class="role-selector-grid">
                <div>
                  <input type="radio" name="role" id="role_developer" value="developer" class="role-card-input" {{ old('role', session('registration_data.role')) == 'developer' ? 'checked' : '' }}>
                  <label for="role_developer" class="role-card">
                    <div class="role-check-badge">
                      <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                      </svg>
                    </div>
                    <div class="role-icon-box">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="16 18 22 12 16 6"></polyline>
                        <polyline points="8 6 2 12 8 18"></polyline>
                      </svg>
                    </div>
                    <div>
                      <div class="role-title">Developer</div>
                      <div class="role-desc">Upload &amp; sell code</div>
                    </div>
                  </label>
                </div>
                <div>
                  <input type="radio" name="role" id="role_buyer" value="buyer" class="role-card-input" {{ old('role', session('registration_data.role', 'buyer')) == 'buyer' ? 'checked' : '' }}>
                  <label for="role_buyer" class="role-card">
                    <div class="role-check-badge">
                      <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                      </svg>
                    </div>
                    <div class="role-icon-box">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                      </svg>
                    </div>
                    <div>
                      <div class="role-title">Buyer</div>
                      <div class="role-desc">Browse &amp; buy code</div>
                    </div>
                  </label>
                </div>
              </div>
              @error('role')
              <span class="invalid-feedback-custom">{{ $message }}</span>
              @enderror
            </div>

            <!-- Full Name -->
            <div class="auth-field-row">
              <label class="form-label-custom" for="name">Full Name <span class="required">*</span></label>
              <div class="custom-input-group">
                <span class="input-icon-left">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                  </svg>
                </span>
                <input type="text" name="name" id="name" class="custom-input" placeholder="John Doe" value="{{ old('name', session('registration_data.name')) }}" required>
              </div>
              @error('name')
              <span class="invalid-feedback-custom">{{ $message }}</span>
              @enderror
            </div>

            <!-- Email Address & Phone Number Grid -->
            <div class="row g-3 auth-field-row">
              <div class="col-md-6">
                <label class="form-label-custom" for="email">Email Address <span class="required">*</span></label>
                <div class="custom-input-group">
                  <span class="input-icon-left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                      <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                  </span>
                  <input type="email" name="email" id="email" class="custom-input" placeholder="john@example.com" value="{{ old('email', session('registration_data.email')) }}" required>
                </div>
                @error('email')
                <span class="invalid-feedback-custom">{{ $message }}</span>
                @enderror
              </div>
              <div class="col-md-6">
                <label class="form-label-custom" for="phone">Phone Number <span class="required">*</span></label>
                <div class="custom-input-group">
                  <span class="input-icon-left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                  </span>
                  <input type="tel" name="phone" id="phone" class="custom-input" placeholder="10-digit number" value="{{ old('phone', session('registration_data.phone')) }}" pattern="[0-9]{10}" maxlength="10" required>
                </div>
                @error('phone')
                <span class="invalid-feedback-custom">{{ $message }}</span>
                @enderror
              </div>
            </div>

            <!-- Submit Step 1 Button -->
            <button type="submit" class="btn-submit-glow" id="btnStep1Submit">
              <span class="btn-text">Verify Email &rarr;</span>
              <span class="spinner-border spinner-border-sm btn-loader d-none" role="status" aria-hidden="true"></span>
              <svg class="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </button>

            <!-- Footer Sign In -->
            <div class="auth-footer-link">
              Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </div>
          </div>
        </form>

        <!-- STEP 2: EMAIL OTP VERIFICATION FORM -->
        <form action="{{ route('user.verify.otp') }}" method="POST" id="step2Form">
          @csrf
          <div class="step-pane {{ $initialStep === 2 ? 'step-active' : 'step-hidden' }}" id="registrationStep2">
            <div class="form-header text-center mb-3">
              <div class="otp-mail-badge mb-2">
                <div class="otp-icon-pulse">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                  </svg>
                </div>
              </div>
              <h2 class="form-title">Verify your email</h2>
              <p class="form-subtitle mb-2">Enter the 6-digit verification code sent to your email.</p>
              <div class="otp-email-chip">
                <span class="user-target-email fw-semibold" id="displayUserEmail">{{ session('registration_data.email', old('email', 'your email')) }}</span>
                <button type="button" class="btn-change-email" id="btnChangeEmail" title="Change email address">
                  <span>&larr; Change Email</span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                </button>
              </div>
            </div>

            <!-- Trust & Expiry Notice -->
            <div class="otp-info-card mb-3">
              <div class="d-flex align-items-center gap-2 mb-1">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2.5">
                  <circle cx="12" cy="12" r="10"></circle>
                  <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span class="otp-info-title">The code expires in <strong>10 minutes</strong>.</span>
              </div>
              <div class="otp-info-sub">Didn't receive the email? Check your spam folder.</div>
            </div>

            <!-- 6-Digit OTP Inputs -->
            <div class="otp-input-container mb-3">
              <label class="form-label-custom text-center d-block mb-2">Enter 6-Digit Verification Code</label>
              <div class="otp-boxes-group otp-inputs" id="otpInputs">
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 1 of 6" autocomplete="one-time-code">
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 2 of 6">
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 3 of 6">
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 4 of 6">
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 5 of 6">
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="Digit 6 of 6">
              </div>
              <input type="hidden" name="otp" id="combinedOtpInput" value="{{ old('otp') }}">
              <div class="otp-validation-msg text-center mt-2" id="otpValidationMsg" style="display: none;"></div>
              @error('otp')
              <span class="invalid-feedback-custom text-center d-block mt-2">{{ $message }}</span>
              @enderror
              @if(session('otp_error'))
              <span class="invalid-feedback-custom text-center d-block mt-2">{{ session('otp_error') }}</span>
              @endif
            </div>

            <!-- Resend OTP Row -->
            <div class="otp-resend-wrapper text-center mb-3">
              <span class="text-secondary" style="font-size: 0.83rem;">Didn't receive the code?</span>
              <button type="button" class="btn-resend-otp" id="resendOtp">
                <span id="resendOtpText">Resend OTP</span>
                <span class="resend-countdown-badge" id="otpTimer" style="display: none;">in 00:30</span>
              </button>
            </div>

            <!-- Primary Confirm OTP Button -->
            <button type="submit" class="btn-submit-glow mb-2" id="verifyOtpButton">
              <span class="btn-text">Confirm OTP &rarr;</span>
              <span class="spinner-border spinner-border-sm btn-loader d-none" role="status" aria-hidden="true"></span>
              <svg class="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </button>
          </div>
        </form>

        <!-- STEP 3: COMPLETE PROFILE FORM -->
        <form action="{{ route('user.complete.registration') }}" method="POST" enctype="multipart/form-data" id="step3Form">
          @csrf
          <div class="step-pane {{ $initialStep === 3 ? 'step-active' : 'step-hidden' }}" id="registrationStep3">
            <div class="form-header">
              <h2 class="form-title">Complete Your Profile</h2>
              <p class="form-subtitle">Your email has been verified. Complete your account setup.</p>
            </div>

            <!-- Password -->
            <div class="auth-field-row">
              <label class="form-label-custom" for="password">Password <span class="required">*</span></label>
              <div class="custom-input-group">
                <span class="input-icon-left">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                  </svg>
                </span>
                <input type="password" name="password" id="password" class="custom-input has-right-icon" placeholder="••••••••••••" required minlength="6">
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

            <!-- Confirm Password -->
            <div class="auth-field-row">
              <label class="form-label-custom" for="password_confirmation">Confirm Password <span class="required">*</span></label>
              <div class="custom-input-group">
                <span class="input-icon-left">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                  </svg>
                </span>
                <input type="password" name="password_confirmation" id="password_confirmation" class="custom-input has-right-icon" placeholder="••••••••••••" required minlength="6">
                <button type="button" class="input-icon-right" id="toggleConfirmPasswordBtn" aria-label="Toggle confirm password visibility">
                  <svg id="eyeConfirmIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                    <line x1="1" y1="1" x2="23" y2="23"></line>
                  </svg>
                </button>
              </div>
              @error('password_confirmation')
              <span class="invalid-feedback-custom">{{ $message }}</span>
              @enderror
            </div>

            <!-- Profile Image Avatar Upload -->
            <div class="auth-field-row">
              <label class="form-label-custom">Profile Image <span class="text-muted fw-normal">(Optional)</span></label>
              <div class="avatar-upload-row" onclick="document.getElementById('avatarInput').click();">
                <input type="file" name="image" id="avatarInput" class="file-input-hidden" accept="image/*" onchange="updateFileName(this)">

                <!-- Avatar Preview / Icon -->
                <div class="avatar-preview-wrap">
                  <img id="imagePreview" src="" alt="Profile Preview" class="avatar-preview-circle" style="display: none;">
                  <div class="avatar-default-icon" id="defaultUploadIcon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                      <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                  </div>
                </div>

                <!-- Upload Info -->
                <div class="avatar-info-col">
                  <div class="avatar-upload-title text-truncate" id="avatarUploadTitle">Upload profile picture</div>
                  <div class="avatar-upload-desc" id="avatarUploadDesc">PNG, JPG, GIF up to 2MB</div>
                </div>

                <button type="button" class="btn-avatar-browse">Browse</button>
              </div>
              @error('image')
              <span class="invalid-feedback-custom">{{ $message }}</span>
              @enderror
            </div>

            <!-- Submit Step 3 Button -->
            <button type="submit" class="btn-submit-glow mb-2" id="btnStep3Submit">
              <span class="btn-text">Create Account &rarr;</span>
              <span class="spinner-border spinner-border-sm btn-loader d-none" role="status" aria-hidden="true"></span>
              <svg class="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </button>

            <!-- Back Action to Step 2 -->
            <div class="text-center mt-2">
              <button type="button" class="btn-back-step" id="backToStep2Btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="19" y1="12" x2="5" y2="12"></line>
                  <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>&larr; Back</span>
              </button>
            </div>
          </div>
        </form>

        <!-- SUCCESS STATE -->
        <div class="step-pane {{ $initialStep === 4 ? 'step-active' : 'step-hidden' }} registration-success-card text-center py-4" id="registrationSuccess">
          <div class="success-icon-badge mb-3">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
          </div>
          <h2 class="form-title mb-1">✓ Account Created!</h2>
          <p class="form-subtitle mb-4">Your email has been verified and your account is ready.</p>
          <a href="{{ route('home.index') }}" class="btn-submit-glow text-decoration-none">
            <span>Continue to DevMarket Lite</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </div>
  </div>

  <!-- Bootstrap JS (for Header Dropdown & Navbar Toggler) -->
  <script src="{{ asset('assets/bootstrap-5.3/js/bootstrap.bundle.min.js') }}"></script>

  <!-- JS Script for 2-Step OTP Verification, Password Toggle & File Upload Name -->
  <script>
    // Password Visibility Toggles
    function setupPasswordToggle(btnId, inputId, iconId) {
      const btn = document.getElementById(btnId);
      const input = document.getElementById(inputId);
      const icon = document.getElementById(iconId);

      if (btn && input && icon) {
        btn.addEventListener('click', function() {
          const isPassword = input.type === 'password';
          input.type = isPassword ? 'text' : 'password';

          if (isPassword) {
            icon.innerHTML = `
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
              <circle cx="12" cy="12" r="3"></circle>
            `;
          } else {
            icon.innerHTML = `
              <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
              <line x1="1" y1="1" x2="23" y2="23"></line>
            `;
          }
        });
      }
    }

    setupPasswordToggle('togglePasswordBtn', 'password', 'eyeIcon');
    setupPasswordToggle('toggleConfirmPasswordBtn', 'password_confirmation', 'eyeConfirmIcon');

    // Avatar Upload & Image Preview
    function updateFileName(input) {
      if (input.files && input.files[0]) {
        const file = input.files[0];

        const reader = new FileReader();
        reader.onload = function(e) {
          const imgPreview = document.getElementById('imagePreview');
          const defaultIcon = document.getElementById('defaultUploadIcon');

          if (imgPreview) {
            imgPreview.src = e.target.result;
            imgPreview.style.display = 'block';
          }
          if (defaultIcon) {
            defaultIcon.style.display = 'none';
          }
        };
        reader.readAsDataURL(file);

        const fileName = file.name;
        const uploadTitle = document.getElementById('avatarUploadTitle');
        const uploadDesc = document.getElementById('avatarUploadDesc');
        if (uploadTitle) uploadTitle.innerText = fileName;
        if (uploadDesc) uploadDesc.innerText = 'Selected (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
      }
    }



    // 3-Step Progressive Registration Management
    document.addEventListener('DOMContentLoaded', function() {

      const resendOtpUrl = @json(route('user.resend.otp'));
      const csrfToken = @json(csrf_token());
      const initialStep = @json($initialStep);

      const stepperStep1 = document.getElementById('stepperStep1');
      const stepperStep2 = document.getElementById('stepperStep2');
      const stepperStep3 = document.getElementById('stepperStep3');

      const step1 = document.getElementById('registrationStep1');
      const step2 = document.getElementById('registrationStep2');
      const step3 = document.getElementById('registrationStep3');
      const stepSuccess = document.getElementById('registrationSuccess');

      const step1Form = document.getElementById('step1Form');
      const step2Form = document.getElementById('step2Form');
      const step3Form = document.getElementById('step3Form');

      const btnStep1Submit = document.getElementById('btnStep1Submit');
      const verifyOtpButton = document.getElementById('verifyOtpButton');
      const btnStep3Submit = document.getElementById('btnStep3Submit');

      const btnChangeEmail = document.getElementById('btnChangeEmail');
      const backToStep2Btn = document.getElementById('backToStep2Btn');

      const emailInput = document.getElementById('email');
      const displayUserEmail = document.getElementById('displayUserEmail');

      // OTP Box Elements
      const otpContainer = document.getElementById('otpInputs');
      const otpBoxes = otpContainer ? otpContainer.querySelectorAll('.otp-box') : [];
      const combinedOtpInput = document.getElementById('combinedOtpInput');
      const otpValidationMsg = document.getElementById('otpValidationMsg');

      // Resend Timer Elements
      const resendOtpBtn = document.getElementById('resendOtp');
      const otpTimer = document.getElementById('otpTimer');
      let countdownTimer = null;
      let countdownSeconds = 30;

      // Switch Step Function
      function goToStep(stepNumber) {
        // Reset panes
        [step1, step2, step3, stepSuccess].forEach(pane => {
          if (pane) {
            pane.classList.add('step-hidden');
            pane.classList.remove('step-active');
          }
        });

        // Reset steppers
        [stepperStep1, stepperStep2, stepperStep3].forEach(item => {
          if (item) {
            item.classList.remove('active', 'completed');
          }
        });

        if (stepNumber === 1) {
          if (step1) {
            step1.classList.remove('step-hidden');
            step1.classList.add('step-active');
          }
          if (stepperStep1) stepperStep1.classList.add('active');
        } else if (stepNumber === 2) {
          if (step2) {
            step2.classList.remove('step-hidden');
            step2.classList.add('step-active');
          }
          if (stepperStep1) stepperStep1.classList.add('completed');
          if (stepperStep2) stepperStep2.classList.add('active');

          if (emailInput && emailInput.value && displayUserEmail) {
            displayUserEmail.textContent = emailInput.value;
          }

          startOtpTimer();

          // Auto-focus first empty OTP box
          setTimeout(() => {
            const firstEmpty = Array.from(otpBoxes).find(b => !b.value) || otpBoxes[0];
            if (firstEmpty) firstEmpty.focus();
          }, 150);
        } else if (stepNumber === 3) {
          if (step3) {
            step3.classList.remove('step-hidden');
            step3.classList.add('step-active');
          }
          if (stepperStep1) stepperStep1.classList.add('completed');
          if (stepperStep2) stepperStep2.classList.add('completed');
          if (stepperStep3) stepperStep3.classList.add('active');

          const passwordField = document.getElementById('password');
          if (passwordField) {
            setTimeout(() => passwordField.focus(), 150);
          }
        } else if (stepNumber === 4) {
          // Success State
          if (stepSuccess) {
            stepSuccess.classList.remove('step-hidden');
            stepSuccess.classList.add('step-active');
          }
          if (stepperStep1) stepperStep1.classList.add('completed');
          if (stepperStep2) stepperStep2.classList.add('completed');
          if (stepperStep3) stepperStep3.classList.add('completed');
        }
      }

      // Step 2 -> Back to Step 1
      if (btnChangeEmail) {
        btnChangeEmail.addEventListener('click', function() {
          goToStep(1);
          if (emailInput) {
            setTimeout(() => {
              emailInput.focus();
              emailInput.select();
            }, 150);
          }
        });
      }

      // Step 3 -> Back to Step 2 (Preserve verified state)
      if (backToStep2Btn) {
        backToStep2Btn.addEventListener('click', function() {
          goToStep(2);
        });
      }

      // Resend OTP Countdown Timer
      function formatTimerText(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `in ${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
      }

      function startOtpTimer() {
        clearInterval(countdownTimer);
        countdownSeconds = 30;
        if (resendOtpBtn) resendOtpBtn.disabled = true;
        if (otpTimer) {
          otpTimer.textContent = formatTimerText(countdownSeconds);
          otpTimer.style.display = 'inline';
        }

        countdownTimer = setInterval(function() {
          countdownSeconds--;
          if (countdownSeconds <= 0) {
            clearInterval(countdownTimer);
            if (resendOtpBtn) resendOtpBtn.disabled = false;
            if (otpTimer) otpTimer.style.display = 'none';
          } else {
            if (otpTimer) otpTimer.textContent = formatTimerText(countdownSeconds);
          }
        }, 1000);
      }

      // Functional Resend OTP via Backend
      if (resendOtpBtn) {
        resendOtpBtn.addEventListener('click', function() {
          if (resendOtpBtn.disabled) return;

          resendOtpBtn.disabled = true;
          const originalText = resendOtpBtn.querySelector('#resendOtpText');
          if (originalText) originalText.textContent = 'Sending...';

          fetch(resendOtpUrl, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
              }
            })
            .then(res => res.json())
            .then(data => {
              if (originalText) originalText.textContent = 'Resend OTP';

              const alertArea = document.getElementById('authAlertArea');
              if (data.success) {
                if (alertArea) {
                  alertArea.innerHTML = `<div class="alert alert-success py-2 mb-3" style="font-size: 0.85rem;">${data.message}</div>`;
                }
                // Clear OTP boxes
                otpBoxes.forEach(box => {
                  box.value = '';
                  box.classList.remove('filled', 'is-invalid');
                });
                syncOtpValue();
                if (otpValidationMsg) otpValidationMsg.style.display = 'none';
                startOtpTimer();
                if (otpBoxes[0]) otpBoxes[0].focus();
              } else {
                resendOtpBtn.disabled = false;
                if (alertArea) {
                  alertArea.innerHTML = `<div class="alert alert-danger py-2 mb-3" style="font-size: 0.85rem;">${data.message || 'Failed to resend OTP.'}</div>`;
                }
              }
            })
            .catch(() => {
              if (originalText) originalText.textContent = 'Resend OTP';
              resendOtpBtn.disabled = false;
              const alertArea = document.getElementById('authAlertArea');
              if (alertArea) {
                alertArea.innerHTML = `<div class="alert alert-danger py-2 mb-3" style="font-size: 0.85rem;">Unable to send the verification email. Please try again.</div>`;
              }
            });
        });
      }

      // Sync 6 OTP boxes to hidden input
      function syncOtpValue() {
        const code = Array.from(otpBoxes).map(b => b.value).join('');
        if (combinedOtpInput) combinedOtpInput.value = code;
        return code;
      }

      // Setup OTP Box Behaviors
      otpBoxes.forEach((box, index) => {
        // Enforce numeric only and auto-advance
        box.addEventListener('input', function() {
          const val = box.value.replace(/[^0-9]/g, '');
          box.value = val ? val[0] : '';

          if (box.value) {
            box.classList.add('filled');
            box.classList.remove('is-invalid');
            if (index < otpBoxes.length - 1) {
              otpBoxes[index + 1].focus();
            }
          } else {
            box.classList.remove('filled');
          }

          syncOtpValue();
          if (otpValidationMsg) otpValidationMsg.style.display = 'none';
        });

        // Keydown navigation (Backspace & Arrows)
        box.addEventListener('keydown', function(e) {
          if (e.key === 'Backspace') {
            if (!box.value && index > 0) {
              otpBoxes[index - 1].focus();
              otpBoxes[index - 1].value = '';
              otpBoxes[index - 1].classList.remove('filled');
              syncOtpValue();
              e.preventDefault();
            }
          } else if (e.key === 'ArrowLeft' && index > 0) {
            otpBoxes[index - 1].focus();
          } else if (e.key === 'ArrowRight' && index < otpBoxes.length - 1) {
            otpBoxes[index + 1].focus();
          }
        });

        // Select text on focus
        box.addEventListener('focus', function() {
          box.select();
        });

        // Paste support for 6-digit code
        box.addEventListener('paste', function(e) {
          e.preventDefault();
          const pastedData = (e.clipboardData || window.clipboardData).getData('text');
          const cleanDigits = pastedData.replace(/\D/g, '').slice(0, 6);

          if (cleanDigits.length > 0) {
            cleanDigits.split('').forEach((char, i) => {
              if (otpBoxes[i]) {
                otpBoxes[i].value = char;
                otpBoxes[i].classList.add('filled');
                otpBoxes[i].classList.remove('is-invalid');
              }
            });

            syncOtpValue();
            if (otpValidationMsg) otpValidationMsg.style.display = 'none';

            const nextIndex = Math.min(cleanDigits.length, otpBoxes.length - 1);
            otpBoxes[nextIndex].focus();
          }
        });
      });

      // Submit Handlers with Loading State & Double-submission Prevention
      if (step1Form) {
        step1Form.addEventListener('submit', function() {
          if (btnStep1Submit) {
            const btnText = btnStep1Submit.querySelector('.btn-text');
            const btnLoader = btnStep1Submit.querySelector('.btn-loader');
            const btnArrow = btnStep1Submit.querySelector('.btn-arrow');

            if (btnText) btnText.textContent = 'Verifying...';
            if (btnLoader) btnLoader.classList.remove('d-none');
            if (btnArrow) btnArrow.style.display = 'none';
            btnStep1Submit.disabled = true;
          }
        });
      }

      if (step2Form) {
        step2Form.addEventListener('submit', function(e) {
          const otp = syncOtpValue();

          if (otp.length < 6) {
            e.preventDefault();

            // Shake animation & invalid highlight
            if (otpContainer) {
              otpContainer.classList.add('shake-error');
              setTimeout(() => otpContainer.classList.remove('shake-error'), 450);
            }

            otpBoxes.forEach(b => {
              if (!b.value) b.classList.add('is-invalid');
            });

            if (otpValidationMsg) {
              otpValidationMsg.textContent = 'Please enter the complete 6-digit verification code.';
              otpValidationMsg.style.display = 'block';
            }

            const firstEmpty = Array.from(otpBoxes).find(b => !b.value) || otpBoxes[0];
            if (firstEmpty) firstEmpty.focus();
            return;
          }

          // Apply loading state on verify button
          if (verifyOtpButton) {
            const btnText = verifyOtpButton.querySelector('.btn-text');
            const btnLoader = verifyOtpButton.querySelector('.btn-loader');
            const btnArrow = verifyOtpButton.querySelector('.btn-arrow');

            if (btnText) btnText.textContent = 'Confirming...';
            if (btnLoader) btnLoader.classList.remove('d-none');
            if (btnArrow) btnArrow.style.display = 'none';
            verifyOtpButton.disabled = true;
          }
        });
      }

      if (step3Form) {
        step3Form.addEventListener('submit', function() {
          if (btnStep3Submit) {
            const btnText = btnStep3Submit.querySelector('.btn-text');
            const btnLoader = btnStep3Submit.querySelector('.btn-loader');
            const btnArrow = btnStep3Submit.querySelector('.btn-arrow');

            if (btnText) btnText.textContent = 'Creating Account...';
            if (btnLoader) btnLoader.classList.remove('d-none');
            if (btnArrow) btnArrow.style.display = 'none';
            btnStep3Submit.disabled = true;
          }
        });
      }

      // Initialize step on page load based on server state
      goToStep(initialStep);

      // Expose helper for external script or testing
      window.DevMarketRegistration = {
        goToStep: goToStep
      };
    });
  </script>

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Portal Login - DevMarket Lite</title>
  <!-- Bootstrap 5 CSS -->
  <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3/css/bootstrap.min.css') }}">
  <!-- Dedicated Admin CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body>

  <div class="admin-login-wrapper">
    <div class="admin-login-card">
      <!-- Admin Header -->
      <div class="admin-header">
        <!-- Security Badge -->
        <div class="admin-badge">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
          </svg>
          Admin Control Panel
        </div>

        <h1 class="admin-title">DevMarket Lite</h1>
        <p class="admin-subtitle">Enter your system administrator credentials to access the management portal.</p>
      </div>

      <!-- Admin Login Form -->
      <form action="{{ route('admin.login') ?? '#' }}" method="POST">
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
            <input type="text" name="email" id="email" class="admin-input" placeholder="admin@devmarket.com" value="{{ old('email') }}" required autofocus>
          </div>
          @error('email')
          <span class="invalid-feedback-custom">{{ $message }}</span>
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
            <input type="password" name="password" id="password" class="admin-input has-right-icon" placeholder="••••••••••••" required>
            <button type="button" class="input-icon-right" id="togglePasswordBtn" title="Toggle Password Visibility">
              <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
              </svg>
            </button>
          </div>
          @error('password')
          <span class="invalid-feedback-custom">{{ $message }}</span>
          @enderror
        </div>

        <!-- Remember Admin Session Checkbox -->
        <div class="admin-checkbox-wrapper">
          <input type="checkbox" name="remember" id="remember" class="admin-checkbox-input">
          <label for="remember" class="admin-checkbox-label">
            Keep me authenticated on this workstation
          </label>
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
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
          </svg>
          Protected by 256-Bit SSL Encrypted Gatekeeper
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
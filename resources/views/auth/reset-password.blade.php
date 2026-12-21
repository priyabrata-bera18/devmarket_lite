@extends('layouts.auth-recovery')

@section('title', 'Reset Password — DevMarket Lite')

@section('content')
<div class="container py-5" style="min-height: 70vh; display: flex; align-items: center;">
    <div class="mx-auto w-100" style="max-width: 460px;">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                <h1 class="h4 fw-bold mb-1">Reset Password</h1>
                <p class="small mb-0 opacity-75">Choose a strong new password for your account.</p>
            </div>
            <div class="card-body p-4 p-md-5 bg-white">
                <form method="POST" action="{{ route('password.update') }}" id="dmResetForm">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="broker" value="{{ $broker ?? 'registrations' }}">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small text-dark">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $email) }}"
                            required
                            autocomplete="email"
                            class="form-control rounded-3 @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small text-dark">New Password</label>
                        <div class="input-group">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Minimum 8 characters"
                                class="form-control rounded-start-3 @error('password') is-invalid @enderror">
                            <button class="btn btn-outline-secondary rounded-end-3 d-inline-flex align-items-center justify-content-center px-3" type="button" onclick="togglePass('password', this)" aria-label="Show password" title="Show password">
                                <svg class="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg class="eye-off-icon d-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text small">Use at least 8 characters with letters, numbers, and symbols.</div>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-semibold small text-dark">Confirm New Password</label>
                        <div class="input-group">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Re-enter your password"
                                class="form-control rounded-start-3">
                            <button class="btn btn-outline-secondary rounded-end-3 d-inline-flex align-items-center justify-content-center px-3" type="button" onclick="togglePass('password_confirmation', this)" aria-label="Show password" title="Show password">
                                <svg class="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg class="eye-off-icon d-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" id="dmResetBtn" class="btn btn-lg w-100 rounded-pill text-white fw-semibold mt-2" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                        Reset Password
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ ($broker ?? 'registrations') === 'admins' ? route('admin.login') : route('login') }}" class="text-decoration-none small fw-semibold" style="color: #6366f1;">
                        &larr; Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function togglePass(id, btn) {
    const input = document.getElementById(id);
    if (!input) return;
    const isPass = input.type === 'password';
    input.type = isPass ? 'text' : 'password';
    const eyeIcon = btn.querySelector('.eye-icon');
    const eyeOffIcon = btn.querySelector('.eye-off-icon');
    if (eyeIcon && eyeOffIcon) {
        eyeIcon.classList.toggle('d-none', isPass);
        eyeOffIcon.classList.toggle('d-none', !isPass);
    }
    const label = isPass ? 'Hide password' : 'Show password';
    btn.setAttribute('aria-label', label);
    btn.setAttribute('title', label);
}
document.getElementById('dmResetForm')?.addEventListener('submit', function () {
    const btn = document.getElementById('dmResetBtn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Resetting...';
    }
});
</script>
@endsection

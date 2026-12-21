@extends('layouts.auth-recovery')

@section('title', 'Forgot Password — DevMarket Lite')

@section('content')
<div class="container py-5" style="min-height: 70vh; display: flex; align-items: center;">
    <div class="mx-auto w-100" style="max-width: 460px;">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                <h1 class="h4 fw-bold mb-1">Forgot Password?</h1>
                <p class="small mb-0 opacity-75">Enter your email and we'll send you reset instructions.</p>
            </div>
            <div class="card-body p-4 p-md-5 bg-white">
                @if (session('status'))
                    <div class="alert alert-success small rounded-3" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" id="dmForgotForm">
                    @csrf
                    <input type="hidden" name="broker" value="{{ $broker ?? 'registrations' }}">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small text-dark">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="you@example.com"
                            class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" id="dmForgotBtn" class="btn btn-lg w-100 rounded-pill text-white fw-semibold mt-2" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                        Send Reset Link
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
document.getElementById('dmForgotForm')?.addEventListener('submit', function () {
    const btn = document.getElementById('dmForgotBtn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Sending...';
    }
});
</script>
@endsection

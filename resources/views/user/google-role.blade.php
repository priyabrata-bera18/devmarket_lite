<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Choose Your Role - DevMarket Lite</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('assets/images/Logo-icon.png') }}">

    {{-- Bootstrap 5.3 CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3/css/bootstrap.min.css') }}">

    {{-- Font Awesome 6 Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Dedicated Google Role Selection Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('assets/css/google-role.css') }}">
</head>
<body>

    {{-- Background Viewport Container with Soft Ambient Effects --}}
    <main class="onboarding-viewport">

        {{-- Subtle Floating Ambient Glow Orbs --}}
        <div class="ambient-glow glow-indigo" aria-hidden="true"></div>
        <div class="ambient-glow glow-purple" aria-hidden="true"></div>
        <div class="ambient-glow glow-cyan" aria-hidden="true"></div>

        {{-- Subtle Ambient Developer Watermark Symbols --}}
        <div class="ambient-decorations" aria-hidden="true">
            <span class="decor-glyph decor-1">&#123;&nbsp;&#125;</span>
            <span class="decor-glyph decor-2">&lt;/&gt;</span>
            <span class="decor-glyph decor-3">&#47;&#47;</span>
            <span class="decor-glyph decor-4">&#36;</span>
        </div>

        {{-- Main Centered Onboarding Card Wrapper --}}
        <div class="onboarding-card-wrapper">
            <div class="onboarding-card">

                {{-- Modal Close Button --}}
                <a href="{{ route('login') }}" class="modal-close-btn" aria-label="Close modal and return to login" title="Cancel and return to login">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </a>

                {{-- DevMarket Lite Branding Header --}}
                <header class="brand-header">
                    <a href="{{ route('home.index') }}" class="brand-badge-link" aria-label="DevMarket Lite Homepage">
                        <img src="{{ asset('assets/images/Logo-icon.png') }}" alt="DevMarket Lite Logo" class="brand-icon-img">
                        <span class="brand-title-text">DevMarket <span class="accent">Lite</span></span>
                    </a>

                    <h1 class="welcome-headline">Welcome to DevMarket Lite</h1>
                    <p class="welcome-subtext">
                        Your Google account is connected successfully. Choose how you want to use the marketplace.
                    </p>
                </header>

                {{-- Session or Validation Alert Messages --}}
                @if(session('error'))
                    <div class="onboarding-alert alert-danger-custom" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if(isset($errors) && $errors->has('role'))
                    <div class="onboarding-alert alert-danger-custom" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $errors->first('role') }}</span>
                    </div>
                @endif

                {{-- Authenticated Google Account Preview Badge --}}
                <section class="google-account-preview" aria-label="Connected Google Account Details">
                    <div class="account-user-block">
                        <div class="avatar-wrapper">
                            @if(!empty($googleUser['image']))
                                <img src="{{ $googleUser['image'] }}"
                                     alt="{{ $googleUser['name'] ?? 'User Avatar' }}"
                                     class="user-avatar-img"
                                     referrerpolicy="no-referrer"
                                     onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'avatar-fallback\'>{{ strtoupper(substr($googleUser['name'] ?? 'U', 0, 1)) }}</div>';">
                            @else
                                <div class="avatar-fallback" aria-hidden="true">
                                    {{ strtoupper(substr($googleUser['name'] ?? 'U', 0, 1)) }}
                                </div>
                            @endif

                            {{-- Official Google 'G' Connected Indicator --}}
                            <div class="google-corner-badge" title="Authenticated with Google" aria-hidden="true">
                                <svg width="12" height="12" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
                                    <path fill="#FBBC05" d="M5.28 14.27A7.195 7.195 0 0 1 4.9 12c0-.79.14-1.57.38-2.27V6.58H1.25A11.96 11.96 0 0 0 0 12c0 1.92.45 3.74 1.25 5.42l4.03-3.15z"/>
                                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                                </svg>
                            </div>
                        </div>

                        <div class="user-meta">
                            <div class="user-meta-name">{{ $googleUser['name'] ?? 'Google User' }}</div>
                            <div class="user-meta-email">{{ $googleUser['email'] ?? '' }}</div>
                        </div>
                    </div>

                    <div class="connection-status-pill">
                        <span class="pulse-dot" aria-hidden="true"></span>
                        <span>Connected</span>
                    </div>
                </section>

                {{-- Role Selection Form --}}
                <form method="POST" action="{{ route('user.google.role.store') }}" id="roleSelectionForm" novalidate>
                    @csrf

                    {{-- Accessible Fieldset & Header --}}
                    <fieldset class="border-0 p-0 m-0">
                        <legend class="visually-hidden">Choose Your Role</legend>

                        <div class="role-section-header">
                            <h2 class="role-section-title">How will you use DevMarket Lite?</h2>
                            <p class="role-section-subtitle">Choose your role to personalize your experience.</p>
                        </div>

                        {{-- Role Cards Grid (Radiogroup) --}}
                        <div class="role-cards-grid" role="radiogroup" aria-label="Select your role">

                            {{-- ========================================================
                                 ROLE 1 — DEVELOPER
                                 ======================================================== --}}
                            <div>
                                <input type="radio"
                                       name="role"
                                       id="role_developer"
                                       value="developer"
                                       class="role-radio-input visually-hidden"
                                       {{ old('role') === 'developer' ? 'checked' : '' }}
                                       required>

                                <label for="role_developer"
                                       class="role-card {{ old('role') === 'developer' ? 'is-selected' : '' }}"
                                       id="roleCardDeveloper"
                                       tabindex="0"
                                       role="radio"
                                       aria-checked="{{ old('role') === 'developer' ? 'true' : 'false' }}"
                                       aria-label="Developer role: Sell your software projects, source code and digital products.">

                                    {{-- Card Top Row: Icon & Check Badge --}}
                                    <div class="role-card-top">
                                        <div class="role-icon-box icon-dev" aria-hidden="true">
                                            <i class="fa-solid fa-code fa-lg"></i>
                                        </div>
                                        <div class="role-check-indicator" aria-hidden="true">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </div>
                                    </div>

                                    {{-- Role Title & Tag --}}
                                    <div class="role-title">
                                        <span>Developer</span>
                                        <span class="role-tag-badge">Creator</span>
                                    </div>

                                    {{-- Role Description --}}
                                    <p class="role-description">
                                        Sell your software projects, source code and digital products.
                                    </p>

                                    {{-- Feature Hints List --}}
                                    <ul class="role-features-list" aria-label="Developer perks">
                                        <li class="feature-hint-item">
                                            <span class="feature-hint-dot" aria-hidden="true">
                                                <i class="fa-solid fa-check fa-xs"></i>
                                            </span>
                                            <span>Publish projects</span>
                                        </li>
                                        <li class="feature-hint-item">
                                            <span class="feature-hint-dot" aria-hidden="true">
                                                <i class="fa-solid fa-check fa-xs"></i>
                                            </span>
                                            <span>Set your own pricing</span>
                                        </li>
                                        <li class="feature-hint-item">
                                            <span class="feature-hint-dot" aria-hidden="true">
                                                <i class="fa-solid fa-check fa-xs"></i>
                                            </span>
                                            <span>Reach buyers</span>
                                        </li>
                                    </ul>
                                </label>
                            </div>

                            {{-- ========================================================
                                 ROLE 2 — BUYER
                                 ======================================================== --}}
                            <div>
                                <input type="radio"
                                       name="role"
                                       id="role_buyer"
                                       value="buyer"
                                       class="role-radio-input visually-hidden"
                                       {{ old('role') === 'buyer' ? 'checked' : '' }}
                                       required>

                                <label for="role_buyer"
                                       class="role-card {{ old('role') === 'buyer' ? 'is-selected' : '' }}"
                                       id="roleCardBuyer"
                                       tabindex="0"
                                       role="radio"
                                       aria-checked="{{ old('role') === 'buyer' ? 'true' : 'false' }}"
                                       aria-label="Buyer role: Discover and purchase ready-to-use software projects.">

                                    {{-- Card Top Row: Icon & Check Badge --}}
                                    <div class="role-card-top">
                                        <div class="role-icon-box icon-buyer" aria-hidden="true">
                                            <i class="fa-solid fa-cart-shopping fa-lg"></i>
                                        </div>
                                        <div class="role-check-indicator" aria-hidden="true">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </div>
                                    </div>

                                    {{-- Role Title & Tag --}}
                                    <div class="role-title">
                                        <span>Buyer</span>
                                        <span class="role-tag-badge">Client</span>
                                    </div>

                                    {{-- Role Description --}}
                                    <p class="role-description">
                                        Discover and purchase ready-to-use software projects.
                                    </p>

                                    {{-- Feature Hints List --}}
                                    <ul class="role-features-list" aria-label="Buyer perks">
                                        <li class="feature-hint-item">
                                            <span class="feature-hint-dot" aria-hidden="true">
                                                <i class="fa-solid fa-check fa-xs"></i>
                                            </span>
                                            <span>Browse projects</span>
                                        </li>
                                        <li class="feature-hint-item">
                                            <span class="feature-hint-dot" aria-hidden="true">
                                                <i class="fa-solid fa-check fa-xs"></i>
                                            </span>
                                            <span>Purchase securely</span>
                                        </li>
                                        <li class="feature-hint-item">
                                            <span class="feature-hint-dot" aria-hidden="true">
                                                <i class="fa-solid fa-check fa-xs"></i>
                                            </span>
                                            <span>Download your projects</span>
                                        </li>
                                    </ul>
                                </label>
                            </div>

                        </div>
                    </fieldset>

                    {{-- Form Actions: Continue Button & Cancel Link --}}
                    <div class="form-actions">
                        <button type="submit"
                                id="continueBtn"
                                class="btn-continue"
                                {{ old('role') ? '' : 'disabled' }}
                                aria-label="Continue with selected role">
                            <span class="btn-text">Continue</span>
                            <span class="btn-icon" aria-hidden="true">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                            <span class="btn-loader d-none" aria-hidden="true">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                                <span>Personalizing your experience...</span>
                            </span>
                        </button>

                        <div class="cancel-link-wrapper">
                            <a href="{{ route('login') }}" class="cancel-link" id="cancelReturnLink">
                                <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
                                <span>Cancel and return to login</span>
                            </a>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </main>

    {{-- Bootstrap 5.3 JS Bundle --}}
    <script src="{{ asset('assets/bootstrap-5.3/js/bootstrap.bundle.min.js') }}"></script>

    {{-- Interactive Role Selection Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleInputs = document.querySelectorAll('.role-radio-input');
            const roleCards = document.querySelectorAll('.role-card');
            const continueBtn = document.getElementById('continueBtn');
            const form = document.getElementById('roleSelectionForm');

            /**
             * Update the visual active state, ARIA properties, and continue button.
             */
            function updateRoleState(selectedRole) {
                roleCards.forEach(card => {
                    const inputId = card.getAttribute('for');
                    const input = document.getElementById(inputId);
                    const isSelected = input && input.value === selectedRole;

                    if (isSelected) {
                        card.classList.add('is-selected');
                        card.setAttribute('aria-checked', 'true');
                    } else {
                        card.classList.remove('is-selected');
                        card.setAttribute('aria-checked', 'false');
                    }
                });

                if (selectedRole) {
                    continueBtn.removeAttribute('disabled');
                } else {
                    continueBtn.setAttribute('disabled', 'disabled');
                }
            }

            // Listen for input radio changes
            roleInputs.forEach(input => {
                input.addEventListener('change', function () {
                    if (this.checked) {
                        updateRoleState(this.value);
                    }
                });
            });

            // Make entire card interactive for clicks and keyboard users
            roleCards.forEach(card => {
                card.addEventListener('click', function (e) {
                    const inputId = this.getAttribute('for');
                    const input = document.getElementById(inputId);
                    if (input && !input.checked) {
                        input.checked = true;
                        input.dispatchEvent(new Event('change'));
                    }
                });

                // Keyboard navigation: Enter or Space selects the role
                card.addEventListener('keydown', function (e) {
                    if (e.key === ' ' || e.key === 'Enter' || e.keyCode === 32 || e.keyCode === 13) {
                        e.preventDefault();
                        const inputId = this.getAttribute('for');
                        const input = document.getElementById(inputId);
                        if (input) {
                            input.checked = true;
                            input.dispatchEvent(new Event('change'));
                        }
                    } else if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                        e.preventDefault();
                        const nextCard = card.closest('.role-cards-grid').querySelector('#roleCardBuyer');
                        if (nextCard) {
                            nextCard.focus();
                            nextCard.click();
                        }
                    } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                        e.preventDefault();
                        const prevCard = card.closest('.role-cards-grid').querySelector('#roleCardDeveloper');
                        if (prevCard) {
                            prevCard.focus();
                            prevCard.click();
                        }
                    }
                });
            });

            // Initialize state on page load (e.g. if old('role') was submitted)
            const initialChecked = document.querySelector('.role-radio-input:checked');
            if (initialChecked) {
                updateRoleState(initialChecked.value);
            }

            // Loading state upon form submission
            if (form) {
                form.addEventListener('submit', function (e) {
                    const checkedInput = document.querySelector('.role-radio-input:checked');
                    if (!checkedInput) {
                        e.preventDefault();
                        return;
                    }

                    // Enable loading animation on Continue button
                    continueBtn.classList.add('is-loading');
                    continueBtn.setAttribute('disabled', 'disabled');
                });
            }
        });
    </script>
</body>
</html>

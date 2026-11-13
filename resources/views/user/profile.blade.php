@extends('layouts.app')

@section('title', 'My Profile - DevMarket Lite')
@section('body_class', 'dm-page-profile')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/profile.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/js/profile.js') }}"></script>
@endpush

@section('content')
<div class="profile-page">

    {{-- Subtle Ambient Glows & Technical Grid Overlay --}}
    <div class="profile-ambient-mesh" aria-hidden="true">
        <div class="profile-glow-orb glow-purple"></div>
        <div class="profile-glow-orb glow-blue"></div>
        <div class="profile-grid-overlay"></div>
    </div>

    <div class="profile-dashboard-wrapper">

        {{-- ==================================================================
             VERTICAL ICON RAIL / SIDE NAVIGATION DOCK (As in Reference UI)
             ================================================================== --}}
        <aside class="profile-nav-dock" aria-label="Profile navigation">
            <a href="{{ route('profile',$user->id) }}" class="dock-btn active" title="Overview" aria-label="Overview">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
                <span class="dock-label">Overview</span>
            </a>

            <a href="{{ route('home.index') }}#projects" class="dock-btn" title="Explore Marketplace" aria-label="Explore Marketplace">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
                </svg>
                <span class="dock-label">Market</span>
            </a>

            <a href="{{ route('profile') }}" class="dock-btn active-pill" title="Profile Details" aria-label="Profile Details">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <span class="dock-label">Profile</span>
            </a>

            <a href="javascript:void(0)" class="dock-btn" data-bs-toggle="modal" data-bs-target="#currencyModal" title="Preferences" aria-label="Preferences">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
                <span class="dock-label">Settings</span>
            </a>
        </aside>

        {{-- ==================================================================
             MAIN PROFILE CANVAS (2-COLUMN REFERENCE LAYOUT)
             ================================================================== --}}
        <div class="profile-main-canvas">

            {{-- -------------------------------------------------------------
                 LEFT COLUMN: IDENTICAL TO REFERENCE VERTICAL PROFILE CARD
                 ------------------------------------------------------------- --}}
            <div class="profile-left-column">
                <div class="profile-id-card">
                    {{-- Profile Header / Cover Photo Banner --}}
                    <div class="profile-id-cover" aria-hidden="true">
                        <div class="profile-id-cover-pattern"></div>
                    </div>

                    {{-- Avatar with edit badge icon --}}
                    <div class="profile-id-avatar-wrap">
                        @php
                        $userAvatarUrl = null;
                        if (!empty($user->image)) {
                        if (str_starts_with($user->image, 'http://') || str_starts_with($user->image, 'https://')) {
                        $userAvatarUrl = $user->image;
                        } elseif (file_exists(public_path('uploads/' . $user->image))) {
                        $userAvatarUrl = asset('uploads/' . $user->image);
                        } elseif (file_exists(public_path($user->image))) {
                        $userAvatarUrl = asset($user->image);
                        }
                        }
                        @endphp

                        <div class="profile-id-avatar-inner" id="profileAvatarDisplayWrap">
                            @if($userAvatarUrl)
                            <img src="{{ $userAvatarUrl }}" alt="{{ $user->name ?? 'User Avatar' }}" class="profile-id-avatar" id="profileAvatarImg">
                            @else
                            @php
                            $trimmedName = trim($user->name ?? 'User');
                            $names = preg_split('/\s+/', $trimmedName);
                            if (count($names) >= 2) {
                            $initials = mb_substr($names[0], 0, 1) . mb_substr(end($names), 0, 1);
                            } else {
                            $initials = mb_substr($trimmedName, 0, 2);
                            }
                            $initials = strtoupper($initials);
                            @endphp
                            <div class="profile-id-avatar-initials" id="profileAvatarInitials">
                                <span>{{ $initials }}</span>
                            </div>
                            @endif
                        </div>
                        <button type="button" class="profile-id-avatar-badge" id="btnAvatarEditTrigger" title="Change Avatar" aria-label="Change Avatar">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                            </svg>
                        </button>
                    </div>

                    {{-- User Full Name --}}
                    <h2 class="profile-id-name">{{ $user->name ?? 'User Name' }}</h2>

                    {{-- Dynamic Role Pill --}}
                    <div class="profile-id-role-wrap">
                        @if(($user->role ?? '') === 'developer')
                        <span class="profile-id-role-pill role-dev">
                            <span class="role-pill-dot"></span>
                            DEVELOPER
                        </span>
                        @elseif(($user->role ?? '') === 'buyer')
                        <span class="profile-id-role-pill role-buyer">
                            <span class="role-pill-dot"></span>
                            BUYER
                        </span>
                        @else
                        <span class="profile-id-role-pill role-buyer">
                            {{ strtoupper($user->role ?? 'MEMBER') }}
                        </span>
                        @endif
                    </div>

                    {{-- Primary Action Button (Reference's Blue Rounded Pill Button) --}}
                    <div class="profile-id-cta-wrap">
                        <button type="button" class="profile-id-primary-btn" id="btnTriggerEditProfile" title="Edit Profile Details">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                            </svg>
                            <span>Edit Profile</span>
                        </button>
                    </div>

                    {{-- Vertical Stack of Read-Only Field Tiles (Matching Image Style) --}}
                    <div class="profile-id-tiles">
                        {{-- Email Tile --}}
                        <div class="profile-id-tile">
                            <span class="profile-tile-label">Email</span>
                            <div class="profile-tile-value" title="{{ $user->email ?? 'Not provided' }}">
                                {{ $user->email ?? 'Not provided' }}
                            </div>
                        </div>

                        {{-- Phone Tile --}}
                        <div class="profile-id-tile">
                            <span class="profile-tile-label">Phone</span>
                            <div class="profile-tile-value">
                                {{ $user->phone ?? 'Not provided' }}
                            </div>
                        </div>

                        {{-- Status / Verification Tile --}}
                        <div class="profile-id-tile">
                            <span class="profile-tile-label">Account Status</span>
                            <div class="profile-tile-value d-flex align-items-center justify-content-between">
                                @if(isset($user->status) && $user->status == 1)
                                <span class="profile-status-text text-active">
                                    <span class="status-pulse-dot"></span> Active
                                </span>
                                @else
                                <span class="profile-status-text text-inactive">
                                    <span class="status-pulse-dot dot-inactive"></span> Inactive
                                </span>
                                @endif
                                <span class="profile-tile-sub">Verified</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- -------------------------------------------------------------
                 RIGHT COLUMN: SUMMARY CARDS + DETAILED OVERVIEW SECTIONS
                 ------------------------------------------------------------- --}}
            <div class="profile-right-column">



                {{-- TOP SUMMARY TILES (Exact Neo-Glassmorphism Stat Cards with Sparklines) --}}
                <div class="profile-summary-cards">
                    {{-- Stat 1: Role Type --}}
                    <div class="profile-stat-card">
                        <div class="stat-card-head">
                            <div>
                                <span class="stat-number stat-indigo">{{ ucfirst($user->role ?? 'Member') }}</span>
                                <span class="stat-title">Marketplace Role</span>
                            </div>
                            <div class="stat-mini-chart chart-indigo">
                                <span style="height: 40%"></span>
                                <span style="height: 65%"></span>
                                <span style="height: 85%"></span>
                                <span style="height: 100%"></span>
                            </div>
                        </div>
                        <div class="stat-meta">
                            <span class="stat-badge badge-indigo">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Verified Account
                            </span>
                        </div>
                    </div>

                    {{-- Stat 2: Country / Region --}}
                    <div class="profile-stat-card">
                        <div class="stat-card-head">
                            <div>
                                <span class="stat-number stat-purple">
                                    {{ !empty($user->country_code) ? strtoupper($user->country_code) : 'N/A' }}
                                </span>
                                <span class="stat-title">Registered Region</span>
                            </div>
                            <div class="stat-mini-chart chart-purple">
                                <span style="height: 50%"></span>
                                <span style="height: 70%"></span>
                                <span style="height: 60%"></span>
                                <span style="height: 90%"></span>
                            </div>
                        </div>
                        <div class="stat-meta">
                            <span class="stat-sub-text">
                                {{ $user->country_code ?? 'Not set yet' }}
                            </span>
                        </div>
                    </div>

                    {{-- Stat 3: Currency Preference --}}
                    <div class="profile-stat-card">
                        <div class="stat-card-head">
                            <div>
                                <span class="stat-number stat-blue">
                                    {{ !empty($user->currency_code) ? strtoupper($user->currency_code) : 'USD' }}
                                </span>
                                <span class="stat-title">Billing Currency</span>
                            </div>
                            <div class="stat-mini-chart chart-blue">
                                <span style="height: 35%"></span>
                                <span style="height: 55%"></span>
                                <span style="height: 75%"></span>
                                <span style="height: 100%"></span>
                            </div>
                        </div>
                        <div class="stat-meta">
                            <span class="stat-sub-text">
                                Multi-Currency Active
                            </span>
                        </div>
                    </div>
                </div>

                {{-- PRIMARY DETAILS CARD (Matching Reference's Tabbed Information Section) --}}
                <div class="profile-details-card" id="profileDetailsCard">
                    <div class="profile-details-tabs" role="tablist">
                        <button type="button" class="details-tab active" id="tabAccountBtn" data-tab-target="#tabPaneAccount" role="tab" aria-selected="true" aria-controls="tabPaneAccount">
                            <span>Account Details</span>
                        </button>
                        <button type="button" class="details-tab" id="tabEditProfileBtn" data-tab-target="#tabPaneEditProfile" role="tab" aria-selected="false" aria-controls="tabPaneEditProfile">
                            <span>Edit Profile</span>
                        </button>
                    </div>

                    {{-- Tab 1: Account Details Read-Only Records Table --}}
                    <div class="profile-tab-pane active" id="tabPaneAccount" role="tabpanel" aria-labelledby="tabAccountBtn">
                        <div class="profile-records-list">
                            {{-- Row 1: Full Name --}}
                            <div class="profile-record-row">
                                <div class="record-meta-icon">
                                    <span class="record-date-badge">
                                        <span class="date-day">01</span>
                                        <span class="date-lbl">USER</span>
                                    </span>
                                </div>
                                <div class="record-info">
                                    <div class="record-name">Full Name</div>
                                    <div class="record-sub">Legal identifier registered on platform</div>
                                </div>
                                <div class="record-status-col">
                                    <span class="badge-record-status status-verified">Confirmed</span>
                                </div>
                                <div class="record-value-col">
                                    <span class="record-val-main">{{ $user->name ?? 'Not provided' }}</span>
                                </div>
                            </div>

                            {{-- Row 2: Email Address --}}
                            <div class="profile-record-row">
                                <div class="record-meta-icon">
                                    <span class="record-date-badge">
                                        <span class="date-day">02</span>
                                        <span class="date-lbl">AUTH</span>
                                    </span>
                                </div>
                                <div class="record-info">
                                    <div class="record-name">Email Address</div>
                                    <div class="record-sub">Used for system alerts, security &amp; login</div>
                                </div>
                                <div class="record-status-col">
                                    <span class="badge-record-status status-verified">Primary</span>
                                </div>
                                <div class="record-value-col">
                                    <span class="record-val-main">{{ $user->email ?? 'Not provided' }}</span>
                                </div>
                            </div>

                            {{-- Row 3: Phone Number --}}
                            <div class="profile-record-row">
                                <div class="record-meta-icon">
                                    <span class="record-date-badge">
                                        <span class="date-day">03</span>
                                        <span class="date-lbl">COMM</span>
                                    </span>
                                </div>
                                <div class="record-info">
                                    <div class="record-name">Mobile Phone</div>
                                    <div class="record-sub">Two-factor &amp; SMS notifications</div>
                                </div>
                                <div class="record-status-col">
                                    <span class="badge-record-status status-neutral">Enabled</span>
                                </div>
                                <div class="record-value-col">
                                    <span class="record-val-main">{{ $user->phone ?? 'Not provided' }}</span>
                                </div>
                            </div>

                            {{-- Row 4: Country & Marketplace Region --}}
                            <div class="profile-record-row">
                                <div class="record-meta-icon">
                                    <span class="record-date-badge">
                                        <span class="date-day">04</span>
                                        <span class="date-lbl">GEO</span>
                                    </span>
                                </div>
                                <div class="record-info">
                                    <div class="record-name">Country / Region</div>
                                    <div class="record-sub">Marketplace catalog location &amp; taxes</div>
                                </div>
                                <div class="record-status-col">
                                    <span class="badge-record-status status-verified">Global</span>
                                </div>
                                <div class="record-value-col">
                                    <span class="record-val-main">{{ $user->country_code ?? 'Not set' }}</span>
                                </div>
                            </div>

                            {{-- Row 5: Currency Preference --}}
                            <div class="profile-record-row">
                                <div class="record-meta-icon">
                                    <span class="record-date-badge">
                                        <span class="date-day">05</span>
                                        <span class="date-lbl">PAY</span>
                                    </span>
                                </div>
                                <div class="record-info">
                                    <div class="record-name">Preferred Currency</div>
                                    <div class="record-sub">Prices shown across marketplace items</div>
                                </div>
                                <div class="record-status-col">
                                    <span class="badge-record-status status-verified">Auto</span>
                                </div>
                                <div class="record-value-col">
                                    <span class="record-val-main">{{ $user->currency_code ?? 'Not set' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tab 2: Edit Profile Form Tab Pane --}}
                    <div class="profile-tab-pane" id="tabPaneEditProfile" role="tabpanel" aria-labelledby="tabEditProfileBtn">
                        <form action="{{ route('profile.update',$user->id) }}" method="POST" enctype="multipart/form-data" class="profile-edit-form">
                            @csrf
                            @method('PUT')

                            <div class="edit-form-header">
                                <h3 class="edit-form-title">Update Profile Details</h3>
                                <p class="edit-form-subtitle">Make changes to your personal details, preferred region, and avatar.</p>
                            </div>

                            <div class="edit-form-grid">
                                {{-- Full Name Field --}}
                                <div class="edit-form-group">
                                    <label for="edit_name" class="edit-field-label">
                                        <span>Full Name</span>
                                        <span class="field-required">*</span>
                                    </label>
                                    <div class="edit-input-wrap">
                                        <svg class="edit-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                        <input type="text" name="name" id="edit_name" class="edit-input @error('name') is-invalid @enderror" value="{{ old('name', $user->name ?? '') }}" required placeholder="Enter full name">
                                    </div>
                                    @error('name')
                                    <span class="edit-field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Email Field (Read Only) --}}
                                <div class="edit-form-group">
                                    <label for="edit_email" class="edit-field-label">
                                        <span>Email Address</span>
                                        <span class="field-lock-tag">Locked</span>
                                    </label>
                                    <div class="edit-input-wrap edit-input-disabled">
                                        <svg class="edit-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                        <input type="email" id="edit_email" class="edit-input" value="{{ $user->email ?? '' }}" readonly disabled>
                                    </div>
                                    <span class="edit-field-help">Email cannot be changed directly for account security.</span>
                                </div>

                                {{-- Phone Number Field --}}
                                <div class="edit-form-group">
                                    <label for="edit_phone" class="edit-field-label">
                                        <span>Mobile Phone</span>
                                        <span class="field-required">*</span>
                                    </label>
                                    <div class="edit-input-wrap">
                                        <svg class="edit-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                        </svg>
                                        <input type="tel" name="phone" id="edit_phone" class="edit-input @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone ?? '') }}" required maxlength="10" placeholder="10-digit phone number">
                                    </div>
                                    @error('phone')
                                    <span class="edit-field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Country / Region Select --}}
                                <div class="edit-form-group">
                                    <label for="edit_country" class="edit-field-label">Country / Region</label>
                                    <div class="edit-input-wrap">
                                        <svg class="edit-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="2" y1="12" x2="22" y2="12"></line>
                                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                        </svg>
                                        <select name="country_code" id="edit_country" class="edit-select">
                                            @php
                                            $supportedCountries = \App\Services\CurrencyService::getCountries();
                                            $selectedCountry = old('country_code', $user->country_code ?? 'IN');
                                            @endphp
                                            @foreach($supportedCountries as $code => $country)
                                            <option value="{{ $code }}" {{ strtoupper($selectedCountry) === $code ? 'selected' : '' }}>
                                                {{ $country['name'] ?? $code }} ({{ $code }})
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Preferred Currency Select --}}
                                <div class="edit-form-group">
                                    <label for="edit_currency" class="edit-field-label">Preferred Currency</label>
                                    <div class="edit-input-wrap">
                                        <svg class="edit-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="12" y1="1" x2="12" y2="23"></line>
                                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                        </svg>
                                        <select name="currency_code" id="edit_currency" class="edit-select">
                                            @php
                                            $supportedCurrencies = \App\Services\CurrencyService::getCurrencies();
                                            $selectedCurrency = old('currency_code', $user->currency_code ?? 'INR');
                                            @endphp
                                            @foreach($supportedCurrencies as $curCode => $curr)
                                            <option value="{{ $curCode }}" {{ strtoupper($selectedCurrency) === $curCode ? 'selected' : '' }}>
                                                {{ $curCode }} - {{ $curr['name'] ?? $curCode }} ({{ $curr['symbol'] ?? '' }})
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Change Avatar File Upload --}}
                                <div class="edit-form-group edit-form-group-full">
                                    <label for="edit_image" class="edit-field-label">Change Profile Picture</label>
                                    <div class="edit-file-upload-wrap">
                                        <input type="file" name="image" id="edit_image" accept="image/png,image/jpeg,image/jpg,image/webp" class="edit-file-input">
                                        <label for="edit_image" class="edit-file-dropzone" id="editFileDropzone">
                                            <div class="dropzone-preview-wrap" id="dropzonePreviewWrap" style="display: none;">
                                                <img src="" alt="Selected Preview" class="dropzone-preview-img" id="dropzonePreviewImg">
                                            </div>
                                            <div class="dropzone-icon" id="dropzoneIcon">
                                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                    <polyline points="17 8 12 3 7 8"></polyline>
                                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                                </svg>
                                            </div>
                                            <div class="dropzone-text">
                                                <span class="dropzone-title">Upload a new profile photo</span>
                                                <span class="dropzone-sub">PNG, JPG, WEBP up to 2MB</span>
                                            </div>
                                        </label>
                                    </div>
                                    @error('image')
                                    <span class="edit-field-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Form Action Buttons --}}
                            <div class="edit-form-actions">
                                <button type="button" class="btn-edit-cancel" id="btnCancelEdit">Cancel</button>
                                <button type="submit" class="btn-edit-save">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    <span>Save Changes</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- BOTTOM CTA CARD: WANT TO UPDATE INFORMATION --}}
                <div class="profile-details-cta-card">
                    <div class="details-cta-text">
                        <h4 class="details-cta-title">Want to update your information?</h4>
                        <p class="details-cta-desc">Keep your profile details up to date so your DevMarket Lite experience stays personalized.</p>
                    </div>
                    <div class="details-cta-action">
                        <button type="button" class="details-cta-btn" id="btnBottomTriggerEdit">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                            </svg>
                            <span>Edit Profile</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
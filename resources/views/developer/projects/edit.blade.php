@extends('layouts.app')

@section('title', 'Edit Project: ' . ($project->title ?? 'Software Listing') . ' — Developer Workspace | DevMarket Lite')
@section('body_class', 'dm-page-project-create dm-page-project-edit')

@push('styles')
{{-- Bootstrap Icons CDN --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Reusing Project Form Foundation Styles & Developer Workspace Language --}}
<link rel="stylesheet" href="{{ asset('assets/css/project-create.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/developer-projects.css') }}">
@endpush

@push('scripts')
{{-- Developer Projects Interactive Script (Live Preview Sync, Dropzone, GSAP) --}}
<script src="{{ asset('assets/js/developer-projects.js') }}"></script>
@endpush

@section('content')
@php
$thumbFile = $project->thumbnail ?? null;
$initialThumbUrl = !empty($thumbFile) ? asset('uploads/projects/' . $thumbFile) : '';
$selectedCategoryId = old('category_id', $project->category_id);
$selectedCurrency = old('currency', $project->currency ?? 'INR');
@endphp

<div class="dm-project-create-page">

    <!-- Ambient Glowing Background Elements & Subtle Grid -->
    <div class="dm-project-create-mesh" aria-hidden="true">
        <div class="dm-proj-glow-orb glow-purple"></div>
        <div class="dm-proj-glow-orb glow-blue"></div>
        <div class="dm-proj-glow-orb glow-cyan"></div>
        <div class="dm-project-create-grid-overlay"></div>
        <div class="dm-project-create-code-glyphs">
            <span class="dm-proj-glyph" style="top: 10%; left: 4%;">&lt;/&gt;</span>
            <span class="dm-proj-glyph" style="top: 24%; right: 6%;">{ }</span>
            <span class="dm-proj-glyph" style="top: 52%; left: 3%;">$()</span>
            <span class="dm-proj-glyph" style="top: 72%; right: 5%;">//</span>
            <span class="dm-proj-glyph" style="top: 88%; left: 5%;">#update</span>
        </div>
    </div>

    <!-- ==========================================================================
         1. BREADCRUMB NAVIGATION
         ========================================================================== -->
    <div class="dm-project-create-breadcrumb-wrap">
        <div class="container-xl">
            <nav aria-label="Breadcrumb navigation">
                <ol class="dm-project-create-breadcrumb m-0 p-0 list-unstyled">
                    <li class="dm-project-create-breadcrumb-item">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('developer.dashboard') ? route('developer.dashboard') : url('/developer/dashboard') }}" class="dm-project-create-breadcrumb-link">
                            <i class="bi bi-house-door"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="dm-project-create-breadcrumb-separator" aria-hidden="true">
                        <i class="bi bi-chevron-right"></i>
                    </li>
                    <li class="dm-project-create-breadcrumb-item">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('projects.index') ? route('projects.index') : url('/projects') }}" class="dm-project-create-breadcrumb-link">
                            <span>Projects</span>
                        </a>
                    </li>
                    <li class="dm-project-create-breadcrumb-separator" aria-hidden="true">
                        <i class="bi bi-chevron-right"></i>
                    </li>
                    <li class="dm-project-create-breadcrumb-item dm-project-create-breadcrumb-current" aria-current="page">
                        <span>Edit #{{ $project->id }}</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- ==========================================================================
         2. HEADER SECTION
         ========================================================================== -->
    <header class="dm-project-create-header">
        <div class="container-xl">
            <div class="dm-project-create-eyebrow-wrap">
                <div class="dm-project-create-eyebrow">
                    <span class="dm-project-create-eyebrow-dot"></span>
                    <span>PROJECT REVISION &bull; ID #{{ $project->id }}</span>
                </div>
            </div>

            <h1 class="dm-project-create-title">
                Edit <span class="dm-gradient-text">{{ $project->title }}</span>
            </h1>

            <p class="dm-project-create-subtitle">
                Update project metadata, pricing, documentation description or upload a revised high-resolution thumbnail.
            </p>
        </div>
    </header>

    <!-- ==========================================================================
         3. MAIN TWO-COLUMN WORKSPACE
         ========================================================================== -->
    <div class="container-xl position-relative z-2">

        {{-- Flash Notification Alerts --}}
        @if (session('success'))
        <div class="dm-project-create-alert dm-project-create-alert-success mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
        @endif

        @if (session('error'))
        <div class="dm-project-create-alert dm-project-create-alert-error mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>{{ session('error') }}</div>
        </div>
        @endif

        <div class="row g-4 g-xl-5 align-items-start">

            <!-- ==============================================================
                 LEFT COLUMN: PROJECT INFORMATION FORM
                 ============================================================== -->
            <div class="col-lg-7 col-xl-7">
                <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="dm-project-form" id="dmProjectEditForm" novalidate>
                    @csrf
                    @method('PUT')

                    <!-- ------------------------------------------------------
                         SECTION 1: PROJECT BASICS
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-form-card-basics">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">01 &bull; BASICS</span>
                                <h2 class="dm-project-form-card-title">Project Details</h2>
                                <p class="dm-project-form-card-desc">Keep your project title and category taxonomy accurate and descriptive.</p>
                            </div>
                        </div>

                        {{-- 1. Project Title --}}
                        <div class="dm-project-form-group">
                            <div class="dm-project-form-label-wrap">
                                <label for="projectTitleInput" class="dm-project-form-label">
                                    Project Title <span class="dm-required">*</span>
                                </label>
                                <span class="dm-char-counter" id="titleCharCounter">0/150</span>
                            </div>
                            <input
                                type="text"
                                name="title"
                                id="projectTitleInput"
                                class="dm-project-form-control @error('title') is-invalid @enderror"
                                placeholder="e.g. Modern E-Commerce SaaS Boilerplate with Multi-Tenancy"
                                value="{{ old('title', $project->title) }}"
                                maxlength="150"
                                required
                                autocomplete="off">
                            <span class="dm-field-hint">A concise title that accurately conveys your software's primary capabilities.</span>
                            @error('title')
                            <div class="dm-project-form-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                        </div>

                        {{-- 2. Category Dropdown --}}
                        <div class="dm-project-form-group">
                            <div class="dm-project-form-label-wrap">
                                <label for="projectCategorySelect" class="dm-project-form-label">
                                    Category <span class="dm-required">*</span>
                                </label>
                            </div>
                            <select
                                name="category_id"
                                id="projectCategorySelect"
                                class="dm-project-form-select @error('category_id') is-invalid @enderror"
                                required>
                                <option value="" disabled>Select an approved category...</option>
                                @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    data-name="{{ $category->name }}"
                                    {{ (string)$selectedCategoryId === (string)$category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            <span class="dm-field-hint">Category classification controls where your listing appears across marketplace search filters.</span>
                            @error('category_id')
                            <div class="dm-project-form-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                        </div>

                        {{-- 3. Project Description --}}
                        <div class="dm-project-form-group">
                            <div class="dm-project-form-label-wrap">
                                <label for="projectDescriptionInput" class="dm-project-form-label">
                                    Project Description <span class="dm-required">*</span>
                                </label>
                                <span class="dm-char-counter" id="descCharCounter">0 characters</span>
                            </div>
                            <textarea
                                name="description"
                                id="projectDescriptionInput"
                                class="dm-project-form-textarea @error('description') is-invalid @enderror"
                                rows="8"
                                placeholder="Describe what problem this project solves, architectural highlights, tech stack used, included modules, and setup instructions..."
                                required>{{ old('description', $project->description) }}</textarea>
                            <span class="dm-field-hint">Comprehensive descriptions build buyer confidence. Detailed breakdown of features and tech stack recommended.</span>
                            @error('description')
                            <div class="dm-project-form-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                        </div>
                    </div>

                    <!-- ------------------------------------------------------
                         SECTION 2: PRICING
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-form-card-pricing">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">02 &bull; MONETIZATION</span>
                                <h2 class="dm-project-form-card-title">Pricing &amp; Currency</h2>
                                <p class="dm-project-form-card-desc">Set your one-time purchase license fee and base catalog currency.</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            {{-- Price Input --}}
                            <div class="col-sm-7">
                                <div class="dm-project-form-group">
                                    <label for="projectPriceInput" class="dm-project-form-label">
                                        Price <span class="dm-required">*</span>
                                    </label>
                                    <div class="dm-project-form-input-group">
                                        <span class="dm-input-group-addon" id="pricingCurrencyAddon">₹</span>
                                        <input
                                            type="number"
                                            name="price"
                                            id="projectPriceInput"
                                            class="dm-project-form-control @error('price') is-invalid @enderror"
                                            placeholder="499"
                                            value="{{ old('price', $project->price) }}"
                                            min="0"
                                            step="0.01"
                                            required>
                                    </div>
                                    <span class="dm-field-hint">Fixed one-time purchase price. Enter 0 for open-source / free distribution.</span>
                                    @error('price')
                                    <div class="dm-project-form-error">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Currency Select --}}
                            <div class="col-sm-5">
                                <div class="dm-project-form-group">
                                    <label for="projectCurrencySelect" class="dm-project-form-label">
                                        Currency <span class="dm-required">*</span>
                                    </label>
                                    <select
                                        name="currency"
                                        id="projectCurrencySelect"
                                        class="dm-project-form-select @error('currency') is-invalid @enderror"
                                        required>
                                        <option value="INR" {{ $selectedCurrency === 'INR' ? 'selected' : '' }}>INR (₹)</option>
                                        <option value="USD" {{ $selectedCurrency === 'USD' ? 'selected' : '' }}>USD ($)</option>
                                        <option value="EUR" {{ $selectedCurrency === 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                        <option value="GBP" {{ $selectedCurrency === 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                                        <option value="AUD" {{ $selectedCurrency === 'AUD' ? 'selected' : '' }}>AUD (A$)</option>
                                        <option value="CAD" {{ $selectedCurrency === 'CAD' ? 'selected' : '' }}>CAD (CA$)</option>
                                    </select>
                                    <span class="dm-field-hint">Primary currency for orders and developer payouts.</span>
                                    @error('currency')
                                    <div class="dm-project-form-error">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ------------------------------------------------------
                         SECTION 3: PROJECT MEDIA & DEMO
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-form-card-media">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">03 &bull; MEDIA & DEMO</span>
                                <h2 class="dm-project-form-card-title">Cover Image &amp; Sandbox Demo</h2>
                                <p class="dm-project-form-card-desc">Upload a fresh visual asset or retain your existing thumbnail automatically.</p>
                            </div>
                        </div>

                        {{-- Current Thumbnail Inspection (if exists) --}}
                        @if(!empty($thumbFile))
                        <div class="dm-project-form-group mb-4">
                            <label class="dm-project-form-label">
                                Current Active Thumbnail
                            </label>
                            <div class="dm-current-thumb-wrapper">
                                <img
                                    src="{{ asset('uploads/projects/' . $thumbFile) }}"
                                    alt="{{ $project->title }}"
                                    class="dm-current-thumb-img">
                                <div class="dm-current-thumb-overlay">
                                    <span class="dm-current-thumb-tag">
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                        <span>Active On Marketplace (uploads/projects/{{ $thumbFile }})</span>
                                    </span>
                                    <span class="text-white-50 small">Keep blank to retain current image</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Upload Replacement Dropzone --}}
                        <div class="dm-project-form-group">
                            <label class="dm-project-form-label">
                                @if(!empty($thumbFile))
                                Upload New Thumbnail <span class="dm-optional">(Optional — replaces current image)</span>
                                @else
                                Project Thumbnail <span class="dm-required">*</span>
                                @endif
                            </label>

                            <div class="dm-project-upload-dropzone" id="projectThumbnailDropzone">
                                <input
                                    type="file"
                                    name="thumbnail"
                                    id="projectThumbnailInput"
                                    class="dm-project-upload-input"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                <div class="dm-project-upload-content">
                                    <div class="dm-project-upload-icon-circle">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                    </div>
                                    <p class="dm-project-upload-title">
                                        <strong>Click to upload</strong> or drag and drop a new cover image
                                    </p>
                                    <p class="dm-project-upload-subtitle">
                                        Recommended resolution 1200 &times; 675 (16:9 ratio, max 5MB)
                                    </p>
                                    <div class="dm-project-upload-badges">
                                        <span class="dm-project-upload-badge">JPG</span>
                                        <span class="dm-project-upload-badge">JPEG</span>
                                        <span class="dm-project-upload-badge">PNG</span>
                                        <span class="dm-project-upload-badge">WEBP</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Active Uploaded File Info Bar --}}
                            <div class="dm-project-upload-active-file" id="uploadFileMeta">
                                <div class="dm-project-upload-file-info">
                                    <div class="dm-project-upload-file-icon">
                                        <i class="bi bi-file-earmark-image"></i>
                                    </div>
                                    <div class="dm-project-upload-file-details">
                                        <span class="dm-project-upload-file-name" id="uploadFileName">replacement.png</span>
                                        <span class="dm-project-upload-file-size" id="uploadFileSize">0 KB</span>
                                    </div>
                                </div>
                                <button type="button" class="dm-project-upload-remove-btn" id="uploadRemoveBtn">
                                    <i class="bi bi-trash3"></i> Remove
                                </button>
                            </div>

                            @error('thumbnail')
                            <div class="dm-project-form-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                        </div>

                        {{-- Live Demo URL --}}
                        <div class="dm-project-form-group">
                            <div class="dm-project-form-label-wrap">
                                <label for="projectDemoUrlInput" class="dm-project-form-label">
                                    Live Demo URL <span class="dm-optional">(Optional)</span>
                                </label>
                            </div>
                            <div class="dm-project-form-input-group">
                                <span class="dm-input-group-addon"><i class="bi bi-link-45deg"></i></span>
                                <input
                                    type="url"
                                    name="demo_url"
                                    id="projectDemoUrlInput"
                                    class="dm-project-form-control @error('demo_url') is-invalid @enderror"
                                    placeholder="https://demo.yourdomain.com"
                                    value="{{ old('demo_url', $project->demo_url) }}">
                            </div>
                            <span class="dm-field-hint">A live preview URL allows potential buyers to test and verify functionality before purchase.</span>
                            @error('demo_url')
                            <div class="dm-project-form-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                        </div>
                    </div>

                    <!-- ------------------------------------------------------
                         SECTION 4: SAVE & CANCEL ACTIONS
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-publish-card">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">04 &bull; SAVE REVISIONS</span>
                                <h2 class="dm-project-form-card-title">Confirm Changes</h2>
                                <p class="dm-project-form-card-desc">Review your updates before saving to your catalog.</p>
                            </div>
                        </div>

                        {{-- Publishing Notice --}}
                        <div class="dm-project-publish-notice">
                            <div class="dm-project-publish-notice-icon">
                                <i class="bi bi-info-circle-fill"></i>
                            </div>
                            <div>
                                <h3 class="dm-project-publish-notice-title">Catalog Quality &amp; Status Notice</h3>
                                <p class="dm-project-publish-notice-text">
                                    Updating project details preserves your existing review status unless critical codebase changes require administrative re-verification.
                                </p>
                            </div>
                        </div>

                        {{-- Form Action Buttons --}}
                        <div class="dm-project-form-actions">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('projects.index') ? route('projects.index') : url('/projects') }}" class="dm-project-btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="dm-project-btn-primary" id="dmSubmitEditBtn">
                                <i class="bi bi-check2-circle"></i>
                                <span>Save Changes</span>
                            </button>
                        </div>
                    </div>

                </form>
            </div>

            <!-- ==============================================================
                 RIGHT COLUMN: LIVE PROJECT PREVIEW CARD (BROWSER STYLE)
                 ============================================================== -->
            <div class="col-lg-5 col-xl-5 dm-project-preview-col">
                <div class="dm-project-preview-sticky">

                    <div class="dm-project-preview-header">
                        <span class="dm-project-preview-header-label">
                            <i class="bi bi-eye"></i> Live Marketplace Preview
                        </span>
                        <div class="dm-preview-live-indicator">
                            <span class="dm-preview-pulse-dot"></span>
                            <span>Interactive Preview</span>
                        </div>
                    </div>

                    <!-- Browser-Style Window Container -->
                    <div class="dm-project-preview-browser">
                        <!-- Browser Window Chrome / Address Bar -->
                        <div class="dm-preview-browser-chrome">
                            <div class="dm-preview-browser-dots" aria-hidden="true">
                                <span class="dm-browser-dot dot-red"></span>
                                <span class="dm-browser-dot dot-yellow"></span>
                                <span class="dm-browser-dot dot-green"></span>
                            </div>
                            <div class="dm-preview-browser-url-bar">
                                <i class="bi bi-lock-fill" style="color: #10b981; font-size: 0.7rem;"></i>
                                <span class="dm-preview-url-host">devmarket.lite/projects/</span><span class="dm-preview-url-slug" id="previewUrlSlug" data-initial-slug="{{ $project->slug }}">{{ $project->slug }}</span>
                            </div>
                        </div>

                        <!-- Marketplace Project Card Preview -->
                        <div class="dm-preview-card">
                            <!-- Card Media / Thumbnail -->
                            <div class="dm-preview-card-media">
                                {{-- Thumbnail Preview Image --}}
                                <img
                                    src="{{ $initialThumbUrl }}"
                                    data-initial-src="{{ $initialThumbUrl }}"
                                    alt="Thumbnail Preview"
                                    id="previewImage"
                                    class="dm-preview-image"
                                    style="{{ !empty($initialThumbUrl) ? 'display: block; opacity: 1;' : 'display: none;' }}">

                                {{-- Placeholder fallback when no initial image exists --}}
                                <div class="dm-preview-placeholder" id="previewPlaceholder" style="{{ !empty($initialThumbUrl) ? 'display: none;' : 'display: flex;' }}">
                                    <div class="dm-preview-placeholder-grid" aria-hidden="true"></div>
                                    <div class="dm-preview-placeholder-icon-wrap">
                                        <i class="bi bi-code-slash"></i>
                                    </div>
                                    <p class="dm-preview-placeholder-text">Thumbnail Preview</p>
                                    <span class="dm-preview-placeholder-sub">Upload a 16:9 cover image on the left</span>
                                </div>

                                {{-- Category Floating Badge --}}
                                <span class="dm-preview-floating-category" id="previewCategoryBadge">
                                    <i class="bi bi-folder2-open"></i> {{ $project->category->name ?? 'Category' }}
                                </span>

                                {{-- Price Floating Tag --}}
                                <span class="dm-preview-floating-price" id="previewPriceTag">
                                    <span id="previewPriceCurrency">₹</span><span id="previewPriceAmount">{{ number_format($project->price, 2) }}</span>
                                </span>
                            </div>

                            <!-- Card Body -->
                            <div class="dm-preview-card-body">
                                <h3 class="dm-preview-card-title" id="previewTitle">
                                    {{ $project->title }}
                                </h3>

                                <p class="dm-preview-card-desc" id="previewDesc">
                                    {{ Str::limit(strip_tags($project->description), 140) }}
                                </p>

                                <div class="dm-preview-card-footer">
                                    <div class="dm-preview-developer-pill">
                                        <span class="dm-preview-developer-avatar">
                                            @php
                                            $currentUser = auth()->guard('test')->user() ?? auth()->user();
                                            $initial = $currentUser && $currentUser->name ? strtoupper(substr($currentUser->name, 0, 1)) : 'D';
                                            @endphp
                                            {{ $initial }}
                                        </span>
                                        <span>{{ $currentUser->name ?? 'You (Author)' }}</span>
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        {{-- Live Demo Link Badge --}}
                                        <a href="{{ $project->demo_url ?? '#' }}" target="_blank" rel="noopener noreferrer" class="dm-preview-demo-badge" id="previewDemoBadge" style="{{ !empty($project->demo_url) ? 'display: inline-flex;' : 'display: none;' }}">
                                            <i class="bi bi-box-arrow-up-right"></i> Demo
                                        </a>

                                        {{-- Current Status Pill --}}
                                        <span class="dm-preview-status-pill">
                                            @if($project->status === 'approved')
                                            <span class="dm-status-dot" style="background: #10b981;"></span> Approved
                                            @elseif($project->status === 'pending')
                                            <span class="dm-status-dot" style="background: #f59e0b;"></span> Pending
                                            @elseif($project->status === 'rejected')
                                            <span class="dm-status-dot" style="background: #ef4444;"></span> Rejected
                                            @else
                                            <span class="dm-status-dot"></span> {{ ucfirst($project->status) }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Helpful Revision Tips Card -->
                    <div class="dm-project-guide-card">
                        <h4 class="dm-project-guide-title">
                            <i class="bi bi-lightbulb-fill text-warning"></i> Revision Checklist
                        </h4>
                        <ul class="dm-project-guide-list">
                            <li class="dm-project-guide-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Existing thumbnail is preserved unless a replacement image is chosen.</span>
                            </li>
                            <li class="dm-project-guide-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Verify pricing and chosen currency matches current market expectations.</span>
                            </li>
                            <li class="dm-project-guide-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Ensure external sandbox links are live and secure over HTTPS.</span>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
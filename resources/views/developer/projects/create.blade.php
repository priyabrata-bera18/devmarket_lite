@extends('layouts.app')

@section('title', 'Create Project — Developer Publishing | DevMarket Lite')
@section('body_class', 'dm-page-project-create')

@push('styles')
{{-- Bootstrap Icons CDN for developer icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Dedicated Project Create Page CSS --}}
<link rel="stylesheet" href="{{ asset('assets/css/project-create.css') }}">
@endpush

@push('scripts')
{{-- Dedicated Project Create Interactive Script (Live Preview, Drag-Drop, GSAP) --}}
<script src="{{ asset('assets/js/project-create.js') }}"></script>
@endpush

@section('content')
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
            <span class="dm-proj-glyph" style="top: 88%; left: 5%;">#release</span>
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
                        <a href="{{ \Illuminate\Support\Facades\Route::has('developer.dashboard') ? route('developer.dashboard') : (\Illuminate\Support\Facades\Route::has('home.index') ? route('home.index') : url('/')) }}" class="dm-project-create-breadcrumb-link">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="dm-project-create-breadcrumb-separator" aria-hidden="true">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </li>
                    <li class="dm-project-create-breadcrumb-item">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('projects.index') ? route('projects.index') : url('/projects') }}" class="dm-project-create-breadcrumb-link">
                            <span>Projects</span>
                        </a>
                    </li>
                    <li class="dm-project-create-breadcrumb-separator" aria-hidden="true">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </li>
                    <li class="dm-project-create-breadcrumb-item dm-project-create-breadcrumb-current" aria-current="page">
                        <span>Create Project</span>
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
                    <span>PROJECT PUBLISHING</span>
                </div>
            </div>

            <h1 class="dm-project-create-title">
                Turn Your Code Into a <span class="dm-gradient-text">Product</span>
            </h1>

            <p class="dm-project-create-subtitle">
                Share your software project with developers looking for ready-to-use solutions.
            </p>
        </div>
    </header>

    <!-- ==========================================================================
         3. MAIN TWO-COLUMN WORKSPACE
         ========================================================================== -->
    <div class="container-xl position-relative z-2">

        {{-- Flash Notification Alerts --}}
        @if (session('success'))
            <div class="dm-project-create-alert dm-project-create-alert-success" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="dm-project-create-alert dm-project-create-alert-error" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <div class="row g-4 g-xl-5 align-items-start">

            <!-- ==============================================================
                 LEFT COLUMN: PROJECT INFORMATION FORM
                 ============================================================== -->
            <div class="col-lg-7 col-xl-7">
                <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" class="dm-project-form" id="dmProjectCreateForm" novalidate>
                    @csrf

                    <!-- ------------------------------------------------------
                         SECTION 1: PROJECT BASICS
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-form-card-basics">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">01 &bull; BASICS</span>
                                <h2 class="dm-project-form-card-title">Project Basics</h2>
                                <p class="dm-project-form-card-desc">Identify your software product and clarify what makes it valuable.</p>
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
                                class="dm-project-form-control @if($errors->has('title')) is-invalid @endif" 
                                placeholder="e.g. Modern E-Commerce SaaS Boilerplate with Multi-Tenancy" 
                                value="{{ old('title') }}" 
                                maxlength="150" 
                                required 
                                autocomplete="off"
                            >
                            <span class="dm-field-hint">A concise, professional title that highlights your project's core functionality.</span>
                            @if ($errors->has('title'))
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first('title') }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- 2. Category --}}
                        <div class="dm-project-form-group">
                            <div class="dm-project-form-label-wrap">
                                <label for="projectCategorySelect" class="dm-project-form-label">
                                    Category <span class="dm-required">*</span>
                                </label>
                            </div>
                            <select 
                                name="category_id" 
                                id="projectCategorySelect" 
                                class="dm-project-form-select @if($errors->has('category_id')) is-invalid @endif" 
                                required
                            >
                                <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Select a category for your project...</option>
                                @foreach($categories as $category)
                                    <option 
                                        value="{{ $category->id }}" 
                                        data-name="{{ $category->name }}" 
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="dm-field-hint">Helps developers discover your project inside curated marketplace taxonomies.</span>
                            @if ($errors->has('category_id'))
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first('category_id') }}</span>
                                </div>
                            @endif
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
                                class="dm-project-form-textarea @if($errors->has('description')) is-invalid @endif" 
                                rows="7" 
                                placeholder="Describe what problem this project solves, architectural highlights, tech stack used, included modules, and setup instructions..." 
                                required
                            >{{ old('description') }}</textarea>
                            <span class="dm-field-hint">A comprehensive overview builds buyer trust. Markdown & code snippets encouraged.</span>
                            @if ($errors->has('description'))
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first('description') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- ------------------------------------------------------
                         SECTION 2: PRICING
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-form-card-pricing">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">02 &bull; MONETIZATION</span>
                                <h2 class="dm-project-form-card-title">Pricing</h2>
                                <p class="dm-project-form-card-desc">Set your one-time purchase price and preferred listing currency.</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            {{-- 4. Price --}}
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
                                            class="dm-project-form-control @if($errors->has('price')) is-invalid @endif" 
                                            placeholder="499" 
                                            value="{{ old('price') }}" 
                                            min="0" 
                                            step="0.01" 
                                            required
                                        >
                                    </div>
                                    <span class="dm-field-hint">One-time license cost for buyers. Enter 0 for free community access.</span>
                                    @if ($errors->has('price'))
                                        <div class="dm-project-form-error">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            <span>{{ $errors->first('price') }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- 5. Currency --}}
                            <div class="col-sm-5">
                                <div class="dm-project-form-group">
                                    <label for="projectCurrencySelect" class="dm-project-form-label">
                                        Currency <span class="dm-required">*</span>
                                    </label>
                                    <select 
                                        name="currency" 
                                        id="projectCurrencySelect" 
                                        class="dm-project-form-select @if($errors->has('currency')) is-invalid @endif" 
                                        required
                                    >
                                        <option value="INR" {{ old('currency', session('preferred_currency', 'INR')) == 'INR' ? 'selected' : '' }}>INR (₹)</option>
                                        <option value="USD" {{ old('currency', session('preferred_currency')) == 'USD' ? 'selected' : '' }}>USD ($)</option>
                                        <option value="EUR" {{ old('currency', session('preferred_currency')) == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                        <option value="GBP" {{ old('currency', session('preferred_currency')) == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                                        <option value="AUD" {{ old('currency', session('preferred_currency')) == 'AUD' ? 'selected' : '' }}>AUD (A$)</option>
                                        <option value="CAD" {{ old('currency', session('preferred_currency')) == 'CAD' ? 'selected' : '' }}>CAD (CA$)</option>
                                    </select>
                                    <span class="dm-field-hint">Base currency used for marketplace payouts.</span>
                                    @if ($errors->has('currency'))
                                        <div class="dm-project-form-error">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            <span>{{ $errors->first('currency') }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ------------------------------------------------------
                         SECTION 3: PROJECT MEDIA
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-form-card-media">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">03 &bull; MEDIA & DEMO</span>
                                <h2 class="dm-project-form-card-title">Project Media</h2>
                                <p class="dm-project-form-card-desc">Visual assets and live demonstrations significantly improve buyer conversion rates.</p>
                            </div>
                        </div>

                        {{-- 6. Project Thumbnail --}}
                        <div class="dm-project-form-group">
                            <label class="dm-project-form-label">
                                Project Thumbnail <span class="dm-required">*</span>
                            </label>

                            <div class="dm-project-upload-dropzone" id="projectThumbnailDropzone">
                                <input 
                                    type="file" 
                                    name="thumbnail" 
                                    id="projectThumbnailInput" 
                                    class="dm-project-upload-input" 
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                >
                                <div class="dm-project-upload-content">
                                    <div class="dm-project-upload-icon-circle">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                    </div>
                                    <p class="dm-project-upload-title">
                                        <strong>Click to upload</strong> or drag and drop your project cover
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
                                        <span class="dm-project-upload-file-name" id="uploadFileName">thumbnail.png</span>
                                        <span class="dm-project-upload-file-size" id="uploadFileSize">1.2 MB</span>
                                    </div>
                                </div>
                                <button type="button" class="dm-project-upload-remove-btn" id="uploadRemoveBtn">
                                    <i class="bi bi-trash3"></i> Remove
                                </button>
                            </div>

                            {{-- Visual Format Error Alert --}}
                            <div class="dm-project-form-error" id="uploadFormatAlert" style="display: none;">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>Please select a valid image file: JPG, JPEG, PNG, or WEBP.</span>
                            </div>

                            @if ($errors->has('thumbnail'))
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first('thumbnail') }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- 7. Live Demo URL --}}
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
                                    class="dm-project-form-control @if($errors->has('demo_url')) is-invalid @endif" 
                                    placeholder="https://demo.yourdomain.com" 
                                    value="{{ old('demo_url') }}"
                                >
                            </div>
                            <span class="dm-field-hint">A hosted sandbox or preview environment gives buyers confidence before purchasing.</span>
                            @if ($errors->has('demo_url'))
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first('demo_url') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- ------------------------------------------------------
                         SECTION 4: PUBLISH
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-publish-card">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">04 &bull; REVIEW &amp; SUBMIT</span>
                                <h2 class="dm-project-form-card-title">Publish</h2>
                                <p class="dm-project-form-card-desc">Review your project listing prior to submission.</p>
                            </div>
                        </div>

                        {{-- Review Notice Banner --}}
                        <div class="dm-project-publish-notice">
                            <div class="dm-project-publish-notice-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div>
                                <h3 class="dm-project-publish-notice-title">Quality &amp; Security Assurance</h3>
                                <p class="dm-project-publish-notice-text">
                                    Your project will be reviewed before appearing in the marketplace. Our verification team validates codebase integrity, security patterns, and asset structure to protect buyers.
                                </p>
                            </div>
                        </div>

                        {{-- Form Action Buttons --}}
                        <div class="dm-project-form-actions">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('projects.index') ? route('projects.index') : url('/projects') }}" class="dm-project-btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="dm-project-btn-primary" id="dmSubmitProjectBtn">
                                <span>Submit Project &rarr;</span>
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
                            <span>Interactive</span>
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
                                <span class="dm-preview-url-host">devmarket.lite/projects/</span><span class="dm-preview-url-slug" id="previewUrlSlug">your-project-slug</span>
                            </div>
                        </div>

                        <!-- Marketplace Project Card Preview -->
                        <div class="dm-preview-card">
                            <!-- Card Media / Thumbnail -->
                            <div class="dm-preview-card-media">
                                {{-- Live Uploaded Image Preview --}}
                                <img src="" alt="Live Thumbnail Preview" id="previewImage" class="dm-preview-image">

                                {{-- Attractive CSS Browser / Project Placeholder --}}
                                <div class="dm-preview-placeholder" id="previewPlaceholder">
                                    <div class="dm-preview-placeholder-grid" aria-hidden="true"></div>
                                    <div class="dm-preview-placeholder-icon-wrap">
                                        <i class="bi bi-code-slash"></i>
                                    </div>
                                    <p class="dm-preview-placeholder-text">Thumbnail Preview</p>
                                    <span class="dm-preview-placeholder-sub">Upload a 16:9 cover image on the left</span>
                                </div>

                                {{-- Category Floating Badge --}}
                                <span class="dm-preview-floating-category" id="previewCategoryBadge">
                                    <i class="bi bi-folder2-open"></i> Category
                                </span>

                                {{-- Price Floating Tag --}}
                                <span class="dm-preview-floating-price" id="previewPriceTag">
                                    <span id="previewPriceCurrency">₹</span><span id="previewPriceAmount">0</span>
                                </span>
                            </div>

                            <!-- Card Body -->
                            <div class="dm-preview-card-body">
                                <h3 class="dm-preview-card-title" id="previewTitle">
                                    Your Project Title
                                </h3>

                                <p class="dm-preview-card-desc" id="previewDesc">
                                    Enter your project description on the left to see how it renders to prospective buyers on DevMarket Lite.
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
                                        <a href="#" target="_blank" rel="noopener noreferrer" class="dm-preview-demo-badge" id="previewDemoBadge">
                                            <i class="bi bi-box-arrow-up-right"></i> Demo
                                        </a>

                                        {{-- In Review Status --}}
                                        <span class="dm-preview-status-pill">
                                            <span class="dm-status-dot"></span> In Review
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Helpful Publishing Guide Box -->
                    <div class="dm-project-guide-card">
                        <h4 class="dm-project-guide-title">
                            <i class="bi bi-lightbulb-fill text-warning"></i> Creator Checklist
                        </h4>
                        <ul class="dm-project-guide-list">
                            <li class="dm-project-guide-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>High-resolution thumbnail (1200&times;675) with clean contrast</span>
                            </li>
                            <li class="dm-project-guide-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Concise documentation covering dependencies and installation</span>
                            </li>
                            <li class="dm-project-guide-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Accurate category assignment helps relevant developers discover you</span>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection

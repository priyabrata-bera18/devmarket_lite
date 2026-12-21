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
    <div class="dm-project-create-container position-relative z-2">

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

        <div class="row g-4 g-xl-4 align-items-start dm-project-layout-row">

            <!-- ==============================================================
                 LEFT COLUMN: PROJECT INFORMATION FORM (Approx 65%)
                 ============================================================== -->
            <div class="col-lg-8 col-xl-8 dm-project-form-col">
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

                        {{-- 2. Domain & Subcategory Selection --}}
                        <div class="row g-3">
                            <div class="col-md-6 dm-project-form-group">
                                <div class="dm-project-form-label-wrap">
                                    <label for="projectMainCategorySelect" class="dm-project-form-label">
                                        Main Category (Domain) <span class="dm-required">*</span>
                                    </label>
                                </div>
                                <select 
                                    name="main_category_id" 
                                    id="projectMainCategorySelect" 
                                    class="dm-project-form-select @if($errors->has('main_category_id')) is-invalid @endif" 
                                    required
                                >
                                    <option value="" disabled {{ old('main_category_id') ? '' : 'selected' }}>Select domain category...</option>
                                    @foreach($mainCategories as $mainCat)
                                        <option 
                                            value="{{ $mainCat->id }}" 
                                            {{ old('main_category_id') == $mainCat->id ? 'selected' : '' }}
                                        >
                                            {{ $mainCat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="dm-field-hint">Broad software domain (e.g., Web Development, App Development).</span>
                                @if ($errors->has('main_category_id'))
                                    <div class="dm-project-form-error">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span>{{ $errors->first('main_category_id') }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6 dm-project-form-group">
                                <div class="dm-project-form-label-wrap">
                                    <label for="projectCategorySelect" class="dm-project-form-label">
                                        Subcategory <span class="dm-required">*</span>
                                    </label>
                                </div>
                                <select 
                                    name="category_id" 
                                    id="projectCategorySelect" 
                                    class="dm-project-form-select @if($errors->has('category_id')) is-invalid @endif" 
                                    required
                                >
                                    <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Select domain first...</option>
                                </select>
                                <span class="dm-field-hint">Specific specialization or application type.</span>
                                @if ($errors->has('category_id'))
                                    <div class="dm-project-form-error">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span>{{ $errors->first('category_id') }}</span>
                                    </div>
                                @endif
                            </div>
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
                         SECTION 3: PROJECT MEDIA & DEMO
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-form-card-media">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">03 &bull; MEDIA & DEMO</span>
                                <h2 class="dm-project-form-card-title">Project Media &amp; Demo</h2>
                                <p class="dm-project-form-card-desc">Visual assets, source packages, and live demonstrations significantly improve buyer conversion rates.</p>
                            </div>
                        </div>

                        {{-- 6. Project Image Gallery (Up to 5 images, max 5MB each) --}}
                        <div class="dm-project-form-group">
                            <div class="dm-project-form-label-wrap">
                                <label class="dm-project-form-label">
                                    Project Gallery Images <span class="dm-required">*</span>
                                </label>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="dm-gallery-capacity-pill" id="galleryCountBadge">0/5 Images</span>
                                </div>
                            </div>

                            <input type="hidden" name="primary_image_index" id="primaryImageIndexInput" value="0">
                            {{-- Compatibility input for single thumbnail fallbacks --}}
                            <input type="file" name="thumbnail" id="projectThumbnailLegacyInput" class="d-none" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                            <div class="dm-project-upload-dropzone dm-upload-dropzone-thumb" id="projectGalleryDropzone">
                                <input 
                                    type="file" 
                                    name="gallery_images[]" 
                                    id="projectGalleryInput" 
                                    class="dm-project-upload-input" 
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    multiple
                                >
                                <div class="dm-project-upload-content">
                                    <div class="dm-project-upload-icon-circle">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                    </div>
                                    <p class="dm-project-upload-title">
                                        <strong>Click to browse</strong> or drag and drop software screenshots
                                    </p>
                                    <p class="dm-project-upload-subtitle">
                                        Upload up to 5 screenshots &bull; Recommended 1200 &times; 675 (16:9 ratio, max 5MB each)
                                    </p>
                                    <div class="dm-project-upload-badges">
                                        <span class="dm-project-upload-badge"><i class="bi bi-image me-1"></i>JPG / PNG / WEBP</span>
                                        <span class="dm-project-upload-badge"><i class="bi bi-file-earmark-check me-1"></i>MAX 5 MB</span>
                                        <span class="dm-project-upload-badge dm-badge-capacity"><i class="bi bi-stack me-1"></i>MAX 5 SLOTS</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Gallery Previews Container --}}
                            <div class="dm-gallery-preview-grid mt-3" id="galleryPreviewGrid" style="display: none;"></div>

                            {{-- Visual Format / Limit Error Alert --}}
                            <div class="dm-project-form-error" id="galleryFormatAlert" style="display: none;">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span id="galleryFormatAlertText">Please select up to 5 valid image files: JPG, JPEG, PNG, or WEBP (max 5 MB each).</span>
                            </div>

                            @if ($errors->has('gallery_images'))
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first('gallery_images') }}</span>
                                </div>
                            @endif
                            @if ($errors->has('gallery_images.*'))
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first('gallery_images.*') }}</span>
                                </div>
                            @endif
                            @if ($errors->has('thumbnail'))
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first('thumbnail') }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- 6b. Direct Multipart Project ZIP Upload (Backblaze B2 Private Cloud Storage) --}}
                        <div class="dm-project-form-group">
                            <div class="dm-project-form-label-wrap">
                                <label class="dm-project-form-label">
                                    Source Code Archive <span class="dm-optional">(Optional — ZIP only, direct cloud upload)</span>
                                </label>
                                <span class="dm-field-hint">Supports large archives directly to private cloud storage.</span>
                            </div>

                            {{-- Hidden input for completed B2 multipart upload session ID --}}
                            <input type="hidden" name="b2_upload_session_id" id="b2UploadSessionId" value="{{ old('b2_upload_session_id') }}">

                            <div class="dm-project-upload-dropzone dm-upload-dropzone-zip" id="projectZipDropzone">
                                <input 
                                    type="file" 
                                    name="source_zip" 
                                    id="projectZipInput" 
                                    class="dm-project-upload-input" 
                                    accept=".zip,application/zip,application/x-zip-compressed"
                                >
                                <div class="dm-project-upload-content">
                                    <div class="dm-project-upload-icon-circle dm-zip-icon-circle">
                                        <i class="bi bi-file-earmark-zip"></i>
                                    </div>
                                    <p class="dm-project-upload-title">
                                        <strong>Select a project ZIP</strong> or drag it here for direct cloud upload
                                    </p>
                                    <p class="dm-project-upload-subtitle">
                                        Direct multipart chunking to Backblaze B2 &bull; Automated technology detection &bull; Large file support
                                    </p>
                                    <div class="dm-project-upload-badges">
                                        <span class="dm-project-upload-badge dm-zip-badge"><i class="bi bi-shield-lock-fill me-1"></i>PRIVATE B2 CLOUD STORAGE</span>
                                        <span class="dm-project-upload-badge"><i class="bi bi-lightning-charge-fill me-1"></i>MULTIPART CHUNKS</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Active Upload / Progress / Completed Card --}}
                            <div class="dm-b2-upload-card" id="b2UploadCard" style="display: none;">
                                <div class="dm-b2-header">
                                    <div class="dm-b2-file-meta">
                                        <div class="dm-b2-file-icon" id="b2FileIcon">
                                            <i class="bi bi-file-earmark-zip-fill"></i>
                                        </div>
                                        <div class="dm-b2-file-details">
                                            <span class="dm-b2-filename" id="b2FileName">project.zip</span>
                                            <span class="dm-b2-filesize" id="b2FileSize">0 MB</span>
                                        </div>
                                    </div>
                                    <span class="dm-b2-status-pill pill-uploading" id="b2StatusPill">
                                        <span class="spinner-border spinner-border-sm me-1" id="b2Spinner" style="width: 0.75rem; height: 0.75rem; border-width: 0.15em;"></span>
                                        <span id="b2StatusText">Uploading...</span>
                                    </span>
                                </div>

                                <div class="dm-b2-progress-wrap" id="b2ProgressWrap">
                                    <div class="dm-b2-progress-bar-bg">
                                        <div class="dm-b2-progress-bar-fill" id="b2ProgressBar" style="width: 0%;"></div>
                                    </div>
                                    <div class="dm-b2-progress-stats">
                                        <span class="dm-b2-stats-text" id="b2StatsText">0 MB / 0 MB</span>
                                        <span class="dm-b2-stats-speed" id="b2StatsSpeed">0 KB/s</span>
                                    </div>
                                </div>

                                <div class="dm-b2-actions">
                                    <button type="button" class="dm-b2-action-btn dm-b2-action-cancel" id="b2CancelBtn" onclick="cancelB2ZipUpload()">
                                        <i class="bi bi-x-circle"></i> Cancel Upload
                                    </button>
                                    <button type="button" class="dm-b2-action-btn dm-b2-action-remove" id="b2RemoveBtn" onclick="removeB2ZipUpload()" style="display: none;">
                                        <i class="bi bi-trash3"></i> Remove File
                                    </button>
                                    <button type="button" class="dm-b2-action-btn dm-b2-action-retry" id="b2RetryBtn" onclick="retryB2ZipUpload()" style="display: none;">
                                        <i class="bi bi-arrow-clockwise"></i> Retry
                                    </button>
                                </div>

                                {{-- Lifecycle Notice after B2 upload completes --}}
                                <div id="b2UploadLifecycleNotice" class="mt-3 p-2 rounded-2 align-items-center gap-2" style="display: none; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.85rem;">
                                    <i class="bi bi-info-circle-fill text-success fs-5"></i>
                                    <div>
                                        <strong>Source ZIP uploaded &amp; verified.</strong>
                                        <span class="d-block text-muted small" style="color: #047857 !important;">Automated technology detection will scan your codebase manifests immediately after you click <strong>Submit Project</strong>.</span>
                                    </div>
                                </div>
                            </div>

                            @if ($errors->has('source_zip'))
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first('source_zip') }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- 7. Live Demo URL --}}
                        <div class="dm-project-form-group">
                            <div class="dm-project-form-label-wrap">
                                <label for="projectDemoUrlInput" class="dm-project-form-label">
                                    Project Demo / Preview URL <span class="dm-optional">(Optional)</span>
                                </label>
                            </div>
                            <div class="mb-2">
                                <select name="preview_type" id="projectPreviewTypeSelect" class="dm-project-form-control @if($errors->has('preview_type')) is-invalid @endif">
                                    <option value="">Select Preview Type (Optional)</option>
                                    @foreach(\App\Models\Project::PREVIEW_TYPES as $key => $label)
                                        <option value="{{ $key }}" @selected(old('preview_type') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('preview_type'))
                                    <div class="dm-project-form-error">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span>{{ $errors->first('preview_type') }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="dm-project-form-input-group">
                                <span class="dm-input-group-addon"><i class="bi bi-link-45deg"></i></span>
                                <input 
                                    type="url" 
                                    name="demo_url" 
                                    id="projectDemoUrlInput" 
                                    class="dm-project-form-control @if($errors->has('demo_url')) is-invalid @endif" 
                                    placeholder="https://demo.example.com" 
                                    value="{{ old('demo_url') }}"
                                >
                            </div>
                            <span class="dm-field-hint" id="projectDemoUrlHint">Provide an optional demo, store listing, documentation, or gameplay preview URL (HTTP/HTTPS).</span>
                            @if ($errors->has('demo_url'))
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first('demo_url') }}</span>
                                </div>
                            @endif
                            <script>
                                (function () {
                                    const select = document.getElementById('projectPreviewTypeSelect');
                                    const input = document.getElementById('projectDemoUrlInput');
                                    const hint = document.getElementById('projectDemoUrlHint');
                                    if (!select || !input || !hint) return;
                                    const meta = {
                                        web_demo: ['https://demo.example.com', 'Live website or web application sandbox URL.'],
                                        android_demo: ['https://play.google.com/store/apps/details?id=...', 'Play Store, APK demo page, or app demonstration URL.'],
                                        ios_demo: ['https://testflight.apple.com/join/...', 'App Store or TestFlight URL.'],
                                        desktop_demo: ['https://example.com/desktop-demo', 'Online demonstration or video URL for your desktop app.'],
                                        game_demo: ['https://example.com/gameplay-demo', 'Gameplay video or playable demo URL.'],
                                        api_docs: ['https://api.example.com/docs', 'Swagger, OpenAPI, or API documentation URL.'],
                                        wp_theme: ['https://theme-demo.example.com', 'Live preview website for your WordPress theme.'],
                                        wp_plugin: ['https://plugin-demo.example.com', 'Live preview website for your WordPress plugin.'],
                                        library_docs: ['https://docs.example.com', 'Documentation or example project URL.'],
                                        video_demo: ['https://www.youtube.com/watch?v=...', 'Video walkthrough or demonstration URL.'],
                                        other_preview: ['https://example.com/preview', 'Any valid HTTP/HTTPS preview URL.'],
                                    };
                                    function updateHint() {
                                        const cfg = meta[select.value];
                                        input.placeholder = cfg ? cfg[0] : 'https://demo.example.com';
                                        hint.textContent = cfg ? cfg[1] : 'Provide an optional demo, store listing, documentation, or gameplay preview URL (HTTP/HTTPS).';
                                    }
                                    select.addEventListener('change', updateHint);
                                    updateHint();
                                })();
                            </script>
                        </div>

                        {{-- 8. Technology Stack Selection & Automated Detection --}}
                        @if(isset($activeTechnologies) && $activeTechnologies->count() > 0)
                        <div class="dm-project-form-group mt-4" id="dmTechnologySelectionGroup">
                            <div class="dm-project-form-label-wrap">
                                <label class="dm-project-form-label">
                                    Technologies &amp; Frameworks <span class="dm-optional">(Select all that apply)</span>
                                </label>
                                <span class="badge bg-indigo-subtle text-indigo border border-indigo-subtle px-2 py-1" id="techSelectionCounter" style="font-size: 0.75rem; color: #4f46e5; background: #eef2ff; border-radius: 6px;">0 Selected</span>
                            </div>
                            <span class="dm-field-hint mb-2 d-block">Upload a source ZIP above to automatically detect and preselect technologies, or search and select manually below.</span>

                            {{-- Pre-Submit Analysis Status & Results Panel --}}
                            <div id="dmPreSubmitAnalysisPanel" class="mb-3 p-3 rounded-3" style="display: none; background: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span id="dmAnalysisSpinner" class="spinner-border spinner-border-sm text-primary" style="display: none;"></span>
                                        <strong id="dmAnalysisStatusTitle" class="small text-dark">Analyzing project contents...</strong>
                                        <span id="dmAnalysisMethodBadge" class="badge bg-light text-secondary border" style="display: none; font-size: 0.7rem;"></span>
                                    </div>
                                    <button type="button" id="dmRetryAnalysisBtn" class="btn btn-sm btn-outline-primary py-0 px-2" style="display: none; font-size: 0.75rem;" onclick="retryPreSubmitAnalysis()">
                                        <i class="bi bi-arrow-clockwise"></i> Retry Analysis
                                    </button>
                                </div>
                                <div id="dmAnalysisResultsList" class="d-flex flex-wrap gap-2"></div>
                                <div id="dmUnmatchedTechWrap" class="mt-2 pt-2 border-top" style="display: none;">
                                    <span class="small text-muted d-block mb-1">Detected but not in active catalog:</span>
                                    <div id="dmUnmatchedTechList" class="d-flex flex-wrap gap-1"></div>
                                </div>
                            </div>

                            {{-- Catalog Search Input --}}
                            <div class="input-group input-group-sm mb-2">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="search" id="techCatalogSearch" class="form-control border-start-0" placeholder="Search Technology Catalog (e.g. Laravel, React, MySQL)..." oninput="filterTechnologyCatalog(this.value)">
                            </div>

                            <div class="row g-2 dm-tech-selection-container" id="dmTechCatalogContainer">
                                @php
                                    $selectedTech = old('technologies', []);
                                @endphp
                                @foreach($activeTechnologies as $tech)
                                <div class="col-sm-6 col-md-4 dm-tech-item-col" data-tech-name="{{ strtolower($tech->name) }}">
                                    <label class="dm-tech-check-item @if(in_array($tech->id, $selectedTech)) is-selected @endif" for="tech_{{ $tech->id }}">
                                        <input class="dm-tech-check-input" type="checkbox" name="technologies[]" value="{{ $tech->id }}" id="tech_{{ $tech->id }}" @if(in_array($tech->id, $selectedTech)) checked @endif onchange="this.dataset.manualTouched = 'true'; this.closest('.dm-tech-check-item').classList.toggle('is-selected', this.checked); updateTechCounter();">
                                        <span class="dm-tech-check-label">
                                            @if($tech->icon)
                                                <i class="{{ $tech->icon }}"></i>
                                            @else
                                                <i class="fa-solid fa-code"></i>
                                            @endif
                                            <span>{{ $tech->name }}</span>
                                            <span class="badge bg-primary-subtle text-primary ms-auto dm-auto-badge" style="display: none; font-size: 0.65rem;">Detected</span>
                                        </span>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- ------------------------------------------------------
                         SECTION 4: PUBLISH
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-publish-card">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">04 &bull; REVIEW &amp; SUBMIT</span>
                                <h2 class="dm-project-form-card-title">Review &amp; Submit</h2>
                                <p class="dm-project-form-card-desc">Review your project listing prior to final submission for moderation.</p>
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
                                    Your project will be reviewed before appearing in the marketplace. Our verification team validates codebase integrity, security patterns, and asset structure to protect both developers and buyers.
                                </p>
                            </div>
                        </div>

                        @include('developer.projects.partials.documentation-fields', ['project' => null])

                        {{-- Form Action Buttons --}}
                        <div class="dm-project-form-actions">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('developer.projects.index') ? route('developer.projects.index') : (\Illuminate\Support\Facades\Route::has('projects.index') ? route('projects.index') : url('/projects')) }}" class="dm-project-btn-secondary">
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
                 RIGHT COLUMN: STICKY PROJECT PREVIEW & GUIDANCE (Approx 35%)
                 ============================================================== -->
            <div class="col-lg-4 col-xl-4 dm-project-preview-col">
                <div class="dm-project-preview-sticky">

                    <!-- 1. Live Marketplace Preview Card -->
                    <div class="dm-sidebar-card dm-sidebar-preview-card">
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
                    </div>

                    <!-- 2. Creator Checklist Card (Dynamic) -->
                    <div class="dm-sidebar-card dm-project-guide-card">
                        <div class="dm-sidebar-card-header">
                            <h4 class="dm-project-guide-title">
                                <i class="bi bi-card-checklist text-primary"></i> Creator Checklist
                            </h4>
                            <span class="dm-checklist-counter" id="checklistProgress">0/5 Completed</span>
                        </div>
                        <ul class="dm-project-guide-list" id="creatorChecklist">
                            <li class="dm-project-guide-item" id="checkItemTitle">
                                <i class="bi bi-circle"></i>
                                <span>Add a clear, descriptive project title</span>
                            </li>
                            <li class="dm-project-guide-item" id="checkItemCategory">
                                <i class="bi bi-circle"></i>
                                <span>Select an approved project category</span>
                            </li>
                            <li class="dm-project-guide-item" id="checkItemDesc">
                                <i class="bi bi-circle"></i>
                                <span>Write a detailed project description (min 30 chars)</span>
                            </li>
                            <li class="dm-project-guide-item" id="checkItemThumb">
                                <i class="bi bi-circle"></i>
                                <span>Upload a high-resolution cover thumbnail</span>
                            </li>
                            <li class="dm-project-guide-item" id="checkItemCode">
                                <i class="bi bi-circle"></i>
                                <span>Provide source code ZIP or live sandbox demo</span>
                            </li>
                        </ul>
                    </div>

                    <!-- 3. Upload Guidelines Card -->
                    <div class="dm-sidebar-card dm-project-guidelines-card">
                        <h4 class="dm-sidebar-card-title">
                            <i class="bi bi-info-circle text-info"></i> Upload Specifications
                        </h4>
                        <div class="dm-guideline-specs">
                            <div class="dm-spec-row">
                                <span class="dm-spec-name"><i class="bi bi-image me-1"></i> Thumbnail</span>
                                <span class="dm-spec-val">JPG, PNG, WEBP (Max 5 MB)</span>
                            </div>
                            <div class="dm-spec-row">
                                <span class="dm-spec-name"><i class="bi bi-file-earmark-zip me-1"></i> Source Archive</span>
                                <span class="dm-spec-val">ZIP format (Max 50 MB)</span>
                            </div>
                            <div class="dm-spec-row">
                                <span class="dm-spec-name"><i class="bi bi-shield-check me-1"></i> Storage</span>
                                <span class="dm-spec-val">Encrypted private storage</span>
                            </div>
                            <div class="dm-spec-row">
                                <span class="dm-spec-name"><i class="bi bi-cpu me-1"></i> Tech Detection</span>
                                <span class="dm-spec-val">Automated manifest scan</span>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Publishing Information Card -->
                    <div class="dm-sidebar-card dm-project-publishing-card">
                        <h4 class="dm-sidebar-card-title">
                            <i class="bi bi-clock-history text-warning"></i> Moderation Process
                        </h4>
                        <p class="dm-sidebar-card-text">
                            All newly created products are queued for staff review to verify dependencies, description accuracy, and pricing fairness before going live.
                        </p>
                        <div class="dm-publishing-steps">
                            <div class="dm-pub-step active">
                                <span class="dm-step-num">1</span>
                                <span>Draft Submission</span>
                            </div>
                            <div class="dm-pub-step">
                                <span class="dm-step-num">2</span>
                                <span>Staff Review</span>
                            </div>
                            <div class="dm-pub-step">
                                <span class="dm-step-num">3</span>
                                <span>Live on Market</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/b2-multipart-uploader.js') }}"></script>
<script>
    let b2UploaderInstance = null;
    let selectedZipFile = null;

    document.addEventListener('DOMContentLoaded', function () {
        // Dynamic Dependent Subcategory Dropdown Logic
        const mainCatSelect = document.getElementById('projectMainCategorySelect');
        const subCatSelect = document.getElementById('projectCategorySelect');
        const selectedSubId = "{{ old('category_id') }}";

        function loadSubcategories(mainCatId, preselectedId = null) {
            if (!subCatSelect) return;
            subCatSelect.innerHTML = '<option value="" disabled selected>Loading subcategories...</option>';
            subCatSelect.disabled = true;

            if (!mainCatId) {
                subCatSelect.innerHTML = '<option value="" disabled selected>Select domain first...</option>';
                return;
            }

            const url = "{{ url('/categories') }}/" + encodeURIComponent(mainCatId) + "/subcategories";
            fetch(url, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                subCatSelect.innerHTML = '<option value="" disabled ' + (!preselectedId ? 'selected' : '') + '>Select a subcategory...</option>';
                if (data.subcategories && data.subcategories.length > 0) {
                    data.subcategories.forEach(sub => {
                        const opt = document.createElement('option');
                        opt.value = sub.id;
                        opt.textContent = sub.name;
                        opt.setAttribute('data-name', sub.name);
                        if (preselectedId && String(sub.id) === String(preselectedId)) {
                            opt.selected = true;
                        }
                        subCatSelect.appendChild(opt);
                    });
                    subCatSelect.disabled = false;
                } else {
                    subCatSelect.innerHTML = '<option value="" disabled selected>No subcategories available</option>';
                    subCatSelect.disabled = true;
                }

                // Trigger change event to update preview badge and checklist
                subCatSelect.dispatchEvent(new Event('change'));
            })
            .catch(err => {
                console.error('Failed to load subcategories:', err);
                subCatSelect.innerHTML = '<option value="" disabled selected>Failed to load subcategories</option>';
                subCatSelect.disabled = false;
            });
        }

        if (mainCatSelect) {
            mainCatSelect.addEventListener('change', function () {
                loadSubcategories(this.value);
            });

            if (mainCatSelect.value) {
                loadSubcategories(mainCatSelect.value, selectedSubId);
            }
        }

        const zipInput = document.getElementById('projectZipInput');
        if (zipInput) {
            zipInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    initiateB2ZipUpload(this.files[0]);
                }
            });
        }

        // Prevent form submission while upload is in progress
        const projectForm = document.getElementById('developerCreateProjectForm');
        if (projectForm) {
            projectForm.addEventListener('submit', function (e) {
                const sessionInput = document.getElementById('b2UploadSessionId');
                const card = document.getElementById('b2UploadCard');
                if (card && card.style.display !== 'none' && (!sessionInput || !sessionInput.value)) {
                    e.preventDefault();
                    alert('Please wait for the project ZIP cloud upload to finish verifying before submitting.');
                }
            });
        }
    });

    function initiateB2ZipUpload(file) {
        if (!file) return;
        selectedZipFile = file;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
            || document.querySelector('input[name="_token"]')?.value;

        const card = document.getElementById('b2UploadCard');
        const dropzone = document.getElementById('projectZipDropzone');
        const fileNameEl = document.getElementById('b2FileName');
        const fileSizeEl = document.getElementById('b2FileSize');
        const statusPill = document.getElementById('b2StatusPill');
        const statusText = document.getElementById('b2StatusText');
        const progressBar = document.getElementById('b2ProgressBar');
        const progressWrap = document.getElementById('b2ProgressWrap');
        const statsText = document.getElementById('b2StatsText');
        const statsSpeed = document.getElementById('b2StatsSpeed');
        const cancelBtn = document.getElementById('b2CancelBtn');
        const removeBtn = document.getElementById('b2RemoveBtn');
        const retryBtn = document.getElementById('b2RetryBtn');
        const spinner = document.getElementById('b2Spinner');
        const sessionInput = document.getElementById('b2UploadSessionId');

        // Reset UI
        if (sessionInput) sessionInput.value = '';
        if (card) {
            card.style.display = 'block';
            card.classList.remove('is-completed', 'is-error');
        }
        if (dropzone) dropzone.style.display = 'none';
        if (fileNameEl) fileNameEl.textContent = file.name;
        if (fileSizeEl) fileSizeEl.textContent = B2MultipartUploader.formatBytes(file.size);
        if (progressBar) progressBar.style.width = '0%';
        if (progressWrap) progressWrap.style.display = 'block';
        if (statsText) statsText.textContent = `0 B / ${B2MultipartUploader.formatBytes(file.size)}`;
        if (statsSpeed) statsSpeed.textContent = '0 KB/s';
        if (cancelBtn) cancelBtn.style.display = 'inline-flex';
        if (removeBtn) removeBtn.style.display = 'none';
        if (retryBtn) retryBtn.style.display = 'none';
        if (spinner) spinner.style.display = 'inline-block';

        b2UploaderInstance = new B2MultipartUploader({
            initiateUrl: '{{ route('developer.projects.zip-upload.initiate') }}',
            presignUrl: '{{ route('developer.projects.zip-upload.presign-part') }}',
            completeUrl: '{{ route('developer.projects.zip-upload.complete') }}',
            abortUrl: '{{ route('developer.projects.zip-upload.abort') }}',
            csrfToken: csrfToken,
            concurrency: 2,
            maxRetries: 3,
            onProgress: (percent, bytesUploaded, totalBytes, speedBytesSec) => {
                if (progressBar) progressBar.style.width = percent + '%';
                if (statsText) statsText.textContent = `${B2MultipartUploader.formatBytes(bytesUploaded)} / ${B2MultipartUploader.formatBytes(totalBytes)} (${percent}%)`;
                if (statsSpeed) statsSpeed.textContent = `${B2MultipartUploader.formatBytes(speedBytesSec)}/s`;
            },
            onStateChange: (state, message) => {
                if (statusText) statusText.textContent = message;
                if (statusPill) {
                    statusPill.className = 'dm-b2-status-pill ' + 
                        (state === 'completed' ? 'pill-completed' : (state === 'error' || state === 'aborted' ? 'pill-error' : (state === 'completing' ? 'pill-completing' : 'pill-uploading')));
                }
            },
            onComplete: (res) => {
                if (sessionInput) sessionInput.value = res.uploadSessionId;
                if (card) {
                    card.classList.remove('is-error');
                    card.classList.add('is-completed');
                }
                if (spinner) spinner.style.display = 'none';
                if (cancelBtn) cancelBtn.style.display = 'none';
                if (removeBtn) removeBtn.style.display = 'inline-flex';
                if (retryBtn) retryBtn.style.display = 'none';
                if (statsSpeed) statsSpeed.textContent = 'Verified in Backblaze B2';

                // Display clear lifecycle banner informing developer when analysis starts
                const b2Notice = document.getElementById('b2UploadLifecycleNotice');
                if (b2Notice) {
                    b2Notice.style.display = 'flex';
                }

                // Clear native input to prevent browser from submitting full file body to PHP
                const zipInput = document.getElementById('projectZipInput');
                if (zipInput) zipInput.value = '';

                if (window.updateChecklistState) {
                    window.updateChecklistState();
                }

                // Trigger automatic pre-submit technology analysis
                if (res.uploadSessionId) {
                    runPreSubmitAnalysis(res.uploadSessionId);
                }
            },
            onError: (err) => {
                if (card) {
                    card.classList.remove('is-completed');
                    card.classList.add('is-error');
                }
                if (spinner) spinner.style.display = 'none';
                if (cancelBtn) cancelBtn.style.display = 'none';
                if (removeBtn) removeBtn.style.display = 'inline-flex';
                if (retryBtn) retryBtn.style.display = 'inline-flex';
                if (statsSpeed) statsSpeed.textContent = 'Upload failed';
            },
            onAbort: () => {
                resetB2ZipUploadUI();
            }
        });

        b2UploaderInstance.start(file);
    }

    function cancelB2ZipUpload() {
        if (b2UploaderInstance) {
            b2UploaderInstance.abort();
        } else {
            resetB2ZipUploadUI();
        }
    }

    function removeB2ZipUpload() {
        if (b2UploaderInstance) {
            b2UploaderInstance.abort();
        }
        resetB2ZipUploadUI();
    }

    function retryB2ZipUpload() {
        if (selectedZipFile) {
            initiateB2ZipUpload(selectedZipFile);
        }
    }

    function resetB2ZipUploadUI() {
        const card = document.getElementById('b2UploadCard');
        const dropzone = document.getElementById('projectZipDropzone');
        const sessionInput = document.getElementById('b2UploadSessionId');
        const zipInput = document.getElementById('projectZipInput');

        if (sessionInput) sessionInput.value = '';
        if (zipInput) zipInput.value = '';
        if (card) card.style.display = 'none';
        if (dropzone) dropzone.style.display = 'flex';
        selectedZipFile = null;
        b2UploaderInstance = null;

        if (window.updateChecklistState) {
            window.updateChecklistState();
        }

        const b2Notice = document.getElementById('b2UploadLifecycleNotice');
        if (b2Notice) {
            b2Notice.style.display = 'none';
        }
    }

    function updateTechCounter() {
        const count = document.querySelectorAll('.dm-tech-check-input:checked').length;
        const counter = document.getElementById('techSelectionCounter');
        if (counter) {
            counter.textContent = `${count} Selected`;
        }
    }
    window.updateTechCounter = updateTechCounter;
    document.addEventListener('DOMContentLoaded', updateTechCounter);

    function filterTechnologyCatalog(query) {
        const q = (query || '').trim().toLowerCase();
        document.querySelectorAll('.dm-tech-item-col').forEach(col => {
            const name = col.getAttribute('data-tech-name') || '';
            col.style.display = (!q || name.includes(q)) ? '' : 'none';
        });
    }
    window.filterTechnologyCatalog = filterTechnologyCatalog;

    let lastAnalyzedSessionId = null;
    function retryPreSubmitAnalysis() {
        if (lastAnalyzedSessionId) {
            runPreSubmitAnalysis(lastAnalyzedSessionId);
        }
    }
    window.retryPreSubmitAnalysis = retryPreSubmitAnalysis;

    async function runPreSubmitAnalysis(sessionId) {
        lastAnalyzedSessionId = sessionId;
        const panel = document.getElementById('dmPreSubmitAnalysisPanel');
        const spinner = document.getElementById('dmAnalysisSpinner');
        const title = document.getElementById('dmAnalysisStatusTitle');
        const methodBadge = document.getElementById('dmAnalysisMethodBadge');
        const retryBtn = document.getElementById('dmRetryAnalysisBtn');
        const resultsList = document.getElementById('dmAnalysisResultsList');
        const unmatchedWrap = document.getElementById('dmUnmatchedTechWrap');
        const unmatchedList = document.getElementById('dmUnmatchedTechList');

        if (!panel) return;

        panel.style.display = 'block';
        if (spinner) spinner.style.display = 'inline-block';
        if (title) title.textContent = 'Analyzing project contents...';
        if (methodBadge) methodBadge.style.display = 'none';
        if (retryBtn) retryBtn.style.display = 'none';
        if (resultsList) resultsList.innerHTML = '';
        if (unmatchedWrap) unmatchedWrap.style.display = 'none';

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch('{{ route('developer.projects.zip-upload.analyze') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ upload_session_id: sessionId })
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Analysis failed.');
            }

            if (spinner) spinner.style.display = 'none';
            if (title) title.textContent = `Analysis completed (${data.detected_count} technologies detected)`;
            if (methodBadge && data.analysis_provider) {
                methodBadge.textContent = data.analysis_provider;
                methodBadge.style.display = 'inline-block';
            }

            // Preselect matched active technologies without overwriting manual user choices
            const matchedIds = data.matched_technology_ids || [];
            matchedIds.forEach(techId => {
                const checkbox = document.getElementById(`tech_${techId}`);
                if (checkbox) {
                    const badge = checkbox.closest('.dm-tech-check-item')?.querySelector('.dm-auto-badge');
                    if (badge) badge.style.display = 'inline-block';
                    if (checkbox.dataset.manualTouched !== 'true' && !checkbox.checked) {
                        checkbox.checked = true;
                        checkbox.closest('.dm-tech-check-item').classList.add('is-selected');
                    }
                }
            });
            updateTechCounter();

            // Render detected badges with confidence & evidence
            if (resultsList && data.detected_technologies) {
                data.detected_technologies.forEach(t => {
                    const badge = document.createElement('span');
                    badge.className = 'dm-tech-detected-badge';
                    badge.title = t.evidence || '';
                    badge.innerHTML = `<i class="bi bi-cpu"></i> <span>${t.name}</span> <span class="badge bg-secondary-subtle text-secondary" style="font-size:0.65rem;">${t.confidence || 'medium'}</span>`;
                    resultsList.appendChild(badge);
                });
            }

            // Render unmatched technologies separately
            if (unmatchedWrap && unmatchedList && data.unmatched_technologies && data.unmatched_technologies.length > 0) {
                unmatchedList.innerHTML = '';
                data.unmatched_technologies.forEach(u => {
                    const pill = document.createElement('span');
                    pill.className = 'badge bg-light text-secondary border';
                    pill.textContent = u.name;
                    unmatchedList.appendChild(pill);
                });
                unmatchedWrap.style.display = 'block';
            }
        } catch (err) {
            if (spinner) spinner.style.display = 'none';
            if (title) title.textContent = 'Analysis failed: ' + (err.message || 'Unknown error');
            if (retryBtn) retryBtn.style.display = 'inline-block';
        }
    }
    window.runPreSubmitAnalysis = runPreSubmitAnalysis;
</script>
@endpush

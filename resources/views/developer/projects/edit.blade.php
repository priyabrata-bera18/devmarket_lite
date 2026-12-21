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
$currentParentId = $project->category?->parent_id ?? null;
$selectedMainCategoryId = old('main_category_id', $currentParentId ?? ($project->category?->isParent() ? $project->category_id : ''));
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
                @if($project->status === 'rejected' && !empty($project->rejection_reason))
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 p-4 mb-4" role="alert">
                        <div class="d-flex align-items-start gap-3">
                            <div class="fs-4 text-danger mt-1">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading fw-bold text-danger mb-1">Administrative Review Feedback (Project Rejected)</h5>
                                <p class="mb-2 text-dark fs-14">Your project submission was reviewed and rejected by the moderation team with the following feedback:</p>
                                <div class="p-3 bg-white bg-opacity-75 rounded-3 border border-danger-subtle text-danger fw-medium font-monospace fs-13">
                                    {{ $project->rejection_reason }}
                                </div>
                                <p class="small text-muted mt-2 mb-0">Please address the feedback above and submit your changes. Your project will be placed back into the pending queue for re-review.</p>
                            </div>
                        </div>
                    </div>
                @endif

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
                                    class="dm-project-form-select @error('main_category_id') is-invalid @enderror" 
                                    required>
                                    <option value="" disabled {{ $selectedMainCategoryId ? '' : 'selected' }}>Select domain category...</option>
                                    @foreach($mainCategories as $mainCat)
                                        <option 
                                            value="{{ $mainCat->id }}" 
                                            {{ (string)$selectedMainCategoryId === (string)$mainCat->id ? 'selected' : '' }}>
                                            {{ $mainCat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="dm-field-hint">Broad software domain (e.g., Web Development, App Development).</span>
                                @error('main_category_id')
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $message }}</span>
                                </div>
                                @enderror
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
                                    class="dm-project-form-select @error('category_id') is-invalid @enderror"
                                    required>
                                    <option value="" disabled {{ $selectedCategoryId ? '' : 'selected' }}>Select a subcategory...</option>
                                    @foreach($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        data-name="{{ $category->name }}"
                                        {{ (string)$selectedCategoryId === (string)$category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <span class="dm-field-hint">Specific specialization or application type.</span>
                                @error('category_id')
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $message }}</span>
                                </div>
                                @enderror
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
                         SECTION 3: PROJECT GALLERY & MEDIA
                         ------------------------------------------------------ -->
                    <div class="dm-project-form-card dm-project-form-card-media">
                        <div class="dm-project-form-card-header">
                            <div>
                                <span class="dm-project-form-section-pill">03 &bull; MEDIA &amp; DEMO</span>
                                <h2 class="dm-project-form-card-title">Project Gallery &amp; Demo</h2>
                                <p class="dm-project-form-card-desc">Curate screenshot sequence, designate your marketplace cover, or upload additional showcase images.</p>
                            </div>
                        </div>

                        {{-- Existing Gallery Images (if any) --}}
                        @php
                            $existingImages = $project->images ?? collect();
                            $existingCount = $existingImages->count();
                            $remainingCapacity = max(0, 5 - $existingCount);
                        @endphp

                        <div class="dm-project-form-group mb-4">
                            <div class="dm-project-form-label-wrap">
                                <label class="dm-project-form-label">
                                    Current Project Gallery
                                </label>
                                <span class="dm-gallery-capacity-pill" id="editGalleryCounter">{{ $existingCount }}/5 Images</span>
                            </div>

                            @if($existingCount > 0)
                                <div class="dm-existing-gallery-grid mb-3" id="existingGalleryGrid" data-initial-count="{{ $existingCount }}">
                                    @foreach($existingImages as $index => $img)
                                        <div class="dm-existing-gallery-card @if($img->is_primary) is-primary @endif" id="existingImageCard_{{ $img->id }}" data-image-id="{{ $img->id }}">
                                            <div class="dm-existing-gallery-thumb">
                                                <img src="{{ asset('uploads/projects/' . $img->image_path) }}" alt="Screenshot {{ $loop->iteration }}">
                                                <div class="dm-existing-gallery-thumb-overlay">
                                                    <span class="dm-gallery-order-tag">#{{ $img->sort_order ?? $index + 1 }}</span>
                                                    <span class="dm-gallery-badge-primary @if(!$img->is_primary) d-none @endif" id="primaryBadge_{{ $img->id }}">
                                                        <i class="bi bi-star-fill text-warning me-1"></i>PRIMARY COVER
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="dm-existing-gallery-controls">
                                                <label class="dm-primary-radio-label" title="Set this screenshot as main cover">
                                                    <input 
                                                        type="radio" 
                                                        name="primary_image_id" 
                                                        value="{{ $img->id }}" 
                                                        {{ $img->is_primary ? 'checked' : '' }}
                                                        class="dm-primary-radio"
                                                        onchange="handlePrimaryChange({{ $img->id }})"
                                                    >
                                                    <span class="dm-primary-radio-custom"></span>
                                                    <span class="dm-primary-radio-text">{{ $img->is_primary ? 'Primary Cover' : 'Set as Primary' }}</span>
                                                </label>
                                                <div class="dm-existing-card-actions">
                                                    <input 
                                                        type="hidden" 
                                                        name="image_order[{{ $img->id }}]" 
                                                        value="{{ $img->sort_order ?? $index }}"
                                                        class="dm-order-input"
                                                    >
                                                    <label class="dm-remove-check-btn" title="Mark for removal on save">
                                                        <input 
                                                            type="checkbox" 
                                                            name="remove_images[]" 
                                                            value="{{ $img->id }}"
                                                            class="dm-remove-checkbox d-none"
                                                            onchange="toggleImageMarkedForRemoval(this, 'existingImageCard_{{ $img->id }}')"
                                                        >
                                                        <span class="dm-remove-btn-inner">
                                                            <i class="bi bi-trash3"></i> <span class="dm-remove-btn-text">Remove</span>
                                                        </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif(!empty($thumbFile))
                                {{-- Legacy fallback when only thumbnail exists without project_images rows --}}
                                <div class="dm-current-thumb-wrapper mb-3">
                                    <img src="{{ asset('uploads/projects/' . $thumbFile) }}" alt="{{ $project->title }}" class="dm-current-thumb-img">
                                    <div class="dm-current-thumb-overlay">
                                        <span class="dm-current-thumb-tag">
                                            <i class="bi bi-check-circle-fill text-success"></i>
                                            <span>Active Thumbnail (uploads/projects/{{ $thumbFile }})</span>
                                        </span>
                                        <span class="text-white-50 small">Upload new gallery images below to upgrade</span>
                                    </div>
                                </div>
                            @else
                                <div class="dm-gallery-empty-notice mb-3 p-4 rounded-3 text-center" style="background: rgba(255, 255, 255, 0.02); border: 2px dashed rgba(255, 255, 255, 0.15);">
                                    <i class="bi bi-images text-muted fs-3 mb-2 d-block"></i>
                                    <span class="text-white fw-semibold small d-block">No gallery images uploaded yet</span>
                                    <span class="text-muted small">Upload up to 5 screenshots using the dropzone below.</span>
                                </div>
                            @endif
                        </div>

                        {{-- Upload Additional / New Gallery Images Dropzone --}}
                        <div class="dm-project-form-group">
                            <div class="dm-project-form-label-wrap">
                                <label class="dm-project-form-label">
                                    Add More Images <span class="dm-optional">(Optional — JPG, JPEG, PNG, WEBP, max 5MB each)</span>
                                </label>
                                <span class="dm-field-hint" id="remainingSlotsHint">{{ $remainingCapacity }} available slot(s) remaining</span>
                            </div>

                            <div class="dm-project-upload-dropzone dm-upload-dropzone-thumb @if($remainingCapacity <= 0) dm-dropzone-disabled @endif" id="projectGalleryDropzone">
                                <input
                                    type="file"
                                    name="gallery_images[]"
                                    id="projectGalleryInput"
                                    class="dm-project-upload-input"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    multiple
                                    @if($remainingCapacity <= 0) disabled @endif
                                >
                                <div class="dm-project-upload-content">
                                    <div class="dm-project-upload-icon-circle">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                    </div>
                                    <p class="dm-project-upload-title">
                                        <strong>Click to browse</strong> or drag and drop new screenshots
                                    </p>
                                    <p class="dm-project-upload-subtitle">
                                        Total project images cannot exceed 5 &bull; Up to 5MB each
                                    </p>
                                    <div class="dm-project-upload-badges">
                                        <span class="dm-project-upload-badge"><i class="bi bi-image me-1"></i>JPG / PNG / WEBP</span>
                                        <span class="dm-project-upload-badge"><i class="bi bi-file-earmark-check me-1"></i>MAX 5 MB</span>
                                        <span class="dm-project-upload-badge dm-badge-capacity" id="capacityBadge"><i class="bi bi-stack me-1"></i>{{ $remainingCapacity }} REMAINING</span>
                                    </div>
                                </div>
                            </div>

                            {{-- New Previews Container --}}
                            <div class="dm-gallery-preview-grid mt-3" id="galleryPreviewGrid" style="display: none;"></div>

                            {{-- Visual Alert --}}
                            <div class="dm-project-form-error" id="galleryFormatAlert" style="display: none;">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span id="galleryFormatAlertText">Please select valid image files: JPG, JPEG, PNG, or WEBP (max 5 MB each).</span>
                            </div>

                            @error('gallery_images')
                            <div class="dm-project-form-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                            @error('gallery_images.*')
                            <div class="dm-project-form-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                            @error('thumbnail')
                            <div class="dm-project-form-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                        </div>

                        {{-- Source Code Archive (Optional Replacement) --}}
                        <div class="dm-project-form-group">
                            <label class="dm-project-form-label">
                                Source Code Archive <span class="dm-optional">(Optional — replaces current ZIP)</span>
                            </label>

                            @if(!empty($project->source_zip))
                            <div class="mb-3 p-3 rounded" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-file-earmark-zip-fill text-primary" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <div class="text-white small fw-bold">Active Private Source Code Archive</div>
                                            <div class="text-muted" style="font-size: 0.78rem;">Stored securely in private cloud storage</div>
                                        </div>
                                    </div>
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25">Uploaded</span>
                                </div>

                                {{-- Display Analysis if exists --}}
                                @if($project->analysis)
                                <div class="mt-2 pt-2 border-top border-secondary border-opacity-25" id="dmProjectAnalysisContainer" data-status="{{ $project->analysis->status }}">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="small text-muted">Automated Technology Detection:</span>
                                        <div id="dmAnalysisStatusBadge">
                                            @if($project->analysis->status === 'completed')
                                                <span class="badge bg-success text-white"><i class="bi bi-check-circle me-1"></i>Analysis Completed</span>
                                            @elseif($project->analysis->status === 'processing')
                                                <span class="badge bg-info text-dark"><i class="bi bi-gear me-1"></i>Analysing Project</span>
                                            @elseif($project->analysis->status === 'failed')
                                                <span class="badge bg-danger text-white"><i class="bi bi-x-circle me-1"></i>Analysis Failed</span>
                                            @else
                                                <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Analysis Pending</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div id="dmDetectedTechContainer" class="d-flex flex-wrap gap-2 mt-2">
                                        @if($project->analysis->status === 'completed' && !empty($project->analysis->detected_technologies))
                                            @foreach($project->analysis->detected_technologies as $tech)
                                            <span class="dm-tech-detected-badge">
                                                <i class="bi bi-cpu"></i>
                                                <span>{{ $tech['name'] }}</span>
                                                @if(!empty($tech['version']))
                                                <span class="text-muted">({{ $tech['version'] }})</span>
                                                @endif
                                                <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.65rem; border-radius: 4px;">{{ ucfirst($tech['confidence']) }}</span>
                                                @if(!empty($tech['technology_id']))
                                                <button type="button" class="btn-add-stack" onclick="var el = document.getElementById('tech_edit_{{ $tech['technology_id'] }}'); if(el){ el.checked = true; el.dispatchEvent(new Event('change')); }" title="Confirm and select in stack">
                                                    <i class="bi bi-plus-circle-fill"></i> Add to Stack
                                                </button>
                                                @endif
                                            </span>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endif

                            {{-- Hidden input for completed B2 multipart upload session ID --}}
                            <input type="hidden" name="b2_upload_session_id" id="b2UploadSessionId" value="{{ old('b2_upload_session_id') }}">

                            <div class="dm-project-upload-dropzone" id="projectZipDropzone" style="min-height: 110px; padding: 1.25rem;">
                                <input 
                                    type="file" 
                                    name="source_zip" 
                                    id="projectZipInput" 
                                    class="dm-project-upload-input" 
                                    accept=".zip,application/zip,application/x-zip-compressed"
                                >
                                <div class="dm-project-upload-content">
                                    <div class="dm-project-upload-icon-circle" style="width: 38px; height: 38px; font-size: 1.15rem;">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                    </div>
                                    <p class="dm-project-upload-title" style="font-size: 0.92rem;">
                                        <strong>Select a replacement ZIP</strong> or drag it here for cloud upload
                                    </p>
                                    <p class="dm-project-upload-subtitle">
                                        Retains current ZIP automatically if kept empty &bull; Direct Backblaze B2 multipart upload
                                    </p>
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
                                            <span class="dm-b2-filename" id="b2FileName">replacement.zip</span>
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
                            </div>

                            @error('source_zip')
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
                                    Project Demo / Preview URL <span class="dm-optional">(Optional)</span>
                                </label>
                            </div>
                            <div class="mb-2">
                                <select name="preview_type" id="projectPreviewTypeSelect" class="dm-project-form-control @error('preview_type') is-invalid @enderror">
                                    <option value="">Select Preview Type (Optional)</option>
                                    @foreach(\App\Models\Project::PREVIEW_TYPES as $key => $label)
                                        <option value="{{ $key }}" @selected(old('preview_type', $project->preview_type) === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('preview_type')
                                <div class="dm-project-form-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $message }}</span>
                                </div>
                                @enderror
                            </div>
                            <div class="dm-project-form-input-group">
                                <span class="dm-input-group-addon"><i class="bi bi-link-45deg"></i></span>
                                <input
                                    type="url"
                                    name="demo_url"
                                    id="projectDemoUrlInput"
                                    class="dm-project-form-control @error('demo_url') is-invalid @enderror"
                                    placeholder="https://demo.example.com"
                                    value="{{ old('demo_url', $project->demo_url) }}">
                            </div>
                            <span class="dm-field-hint" id="projectDemoUrlHint">Provide an optional demo, store listing, documentation, or gameplay preview URL (HTTP/HTTPS).</span>
                            @error('demo_url')
                            <div class="dm-project-form-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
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

                        {{-- Technology Stack Selection & Synchronization --}}
                        @if(isset($activeTechnologies) && $activeTechnologies->count() > 0)
                        <div class="dm-project-form-group mt-4" id="dmTechnologySelectionGroup">
                            <div class="dm-project-form-label-wrap">
                                <label class="dm-project-form-label">
                                    Technologies &amp; Frameworks <span class="dm-optional">(Confirmed Stack)</span>
                                </label>
                                <span class="badge bg-indigo-subtle text-indigo border border-indigo-subtle px-2 py-1" id="techSelectionCounter" style="font-size: 0.75rem; color: #4f46e5; background: #eef2ff; border-radius: 6px;">
                                    {{ count($project->technologies->pluck('id')->all()) }} Selected
                                </span>
                            </div>
                            <span class="dm-field-hint mb-2 d-block">Manage the technologies associated with this project. Confirmed items appear on the project page and power marketplace filtering.</span>
                            <div class="row g-2 dm-tech-selection-container">
                                @php
                                    $currentTechIds = old('technologies', $project->technologies->pluck('id')->all());
                                @endphp
                                @foreach($activeTechnologies as $tech)
                                <div class="col-sm-6 col-md-4">
                                    <label class="dm-tech-check-item @if(in_array($tech->id, $currentTechIds)) is-selected @endif" for="tech_edit_{{ $tech->id }}">
                                        <input class="dm-tech-check-input" type="checkbox" name="technologies[]" value="{{ $tech->id }}" id="tech_edit_{{ $tech->id }}" @if(in_array($tech->id, $currentTechIds)) checked @endif onchange="this.closest('.dm-tech-check-item').classList.toggle('is-selected', this.checked); updateTechCounter();">
                                        <span class="dm-tech-check-label">
                                            @if($tech->icon)
                                                <i class="{{ $tech->icon }}"></i>
                                            @else
                                                <i class="fa-solid fa-code"></i>
                                            @endif
                                            <span>{{ $tech->name }}</span>
                                        </span>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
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

                        @include('developer.projects.partials.documentation-fields', ['project' => $project])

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

@push('scripts')
<script>
    function handlePrimaryChange(selectedImgId) {
        document.querySelectorAll('.dm-existing-gallery-card').forEach(card => {
            const imgId = card.getAttribute('data-image-id');
            const badge = document.getElementById('primaryBadge_' + imgId);
            const radioText = card.querySelector('.dm-primary-radio-text');
            const isTarget = String(imgId) === String(selectedImgId);

            card.classList.toggle('is-primary', isTarget);
            if (badge) badge.classList.toggle('d-none', !isTarget);
            if (radioText) radioText.textContent = isTarget ? 'Primary Cover' : 'Set as Primary';
        });

        // Update live preview window image if available
        const selectedCard = document.getElementById('existingImageCard_' + selectedImgId);
        const previewImage = document.getElementById('previewImage');
        if (selectedCard && previewImage) {
            const img = selectedCard.querySelector('img');
            if (img && img.src) {
                previewImage.src = img.src;
                previewImage.style.display = 'block';
            }
        }
    }

    function toggleImageMarkedForRemoval(checkbox, cardId) {
        const card = document.getElementById(cardId);
        if (!card) return;

        const btnText = card.querySelector('.dm-remove-btn-text');
        const isMarked = checkbox.checked;

        card.classList.toggle('is-marked-removal', isMarked);
        if (btnText) {
            btnText.textContent = isMarked ? 'Undo' : 'Remove';
        }

        // Recalculate remaining capacity
        updateCapacityDisplay();
    }

    function updateCapacityDisplay() {
        const grid = document.getElementById('existingGalleryGrid');
        if (!grid) return;

        const totalExisting = grid.querySelectorAll('.dm-existing-gallery-card').length;
        const markedForRemoval = grid.querySelectorAll('.dm-remove-checkbox:checked').length;
        const activeExisting = totalExisting - markedForRemoval;
        const remaining = Math.max(0, 5 - activeExisting);

        const counter = document.getElementById('editGalleryCounter');
        if (counter) {
            counter.textContent = `${activeExisting}/5 Images`;
        }

        const hint = document.getElementById('remainingSlotsHint');
        if (hint) {
            hint.textContent = `${remaining} available slot(s) remaining`;
        }

        const badge = document.getElementById('capacityBadge');
        if (badge) {
            badge.innerHTML = `<i class="bi bi-stack me-1"></i>${remaining} REMAINING`;
        }

        const dropzone = document.getElementById('projectGalleryDropzone');
        const fileInput = document.getElementById('projectGalleryInput');
        if (dropzone && fileInput) {
            if (remaining <= 0) {
                dropzone.classList.add('dm-dropzone-disabled');
                fileInput.disabled = true;
            } else {
                dropzone.classList.remove('dm-dropzone-disabled');
                fileInput.disabled = false;
            }
        }
    }

    function handleZipSelect(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        const fileNameEl = document.getElementById('zipFileName');
        const fileSizeEl = document.getElementById('zipFileSize');
        const metaEl = document.getElementById('zipFileMeta');
        const dropzone = document.getElementById('projectZipDropzone');

        if (fileNameEl) fileNameEl.textContent = file.name;
        if (fileSizeEl) fileSizeEl.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
        if (metaEl) metaEl.style.display = 'flex';
        if (dropzone) dropzone.style.display = 'none';
    }

    function clearZipSelection() {
        const input = document.getElementById('projectZipInput');
        const metaEl = document.getElementById('zipFileMeta');
        const dropzone = document.getElementById('projectZipDropzone');

        if (input) input.value = '';
        if (metaEl) metaEl.style.display = 'none';
        if (dropzone) dropzone.style.display = 'flex';
    }
</script>
<script src="{{ asset('assets/js/project-create.js') }}"></script>
<script src="{{ asset('assets/js/b2-multipart-uploader.js') }}"></script>
<script>
    let b2UploaderInstance = null;
    let selectedZipFile = null;

    document.addEventListener('DOMContentLoaded', function () {
        // Dynamic Dependent Subcategory Dropdown Logic
        const mainCatSelect = document.getElementById('projectMainCategorySelect');
        const subCatSelect = document.getElementById('projectCategorySelect');
        const selectedSubId = "{{ $selectedCategoryId }}";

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

                // Trigger change event to update preview badge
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

            // When page loads, if main category is selected, keep or load subcategories
            mainCatSelect.addEventListener('focus', function () {
                // Keep preloaded list until user actively changes domain
            });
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
        const projectForm = document.getElementById('developerEditProjectForm');
        if (projectForm) {
            projectForm.addEventListener('submit', function (e) {
                const sessionInput = document.getElementById('b2UploadSessionId');
                const card = document.getElementById('b2UploadCard');
                if (card && card.style.display !== 'none' && (!sessionInput || !sessionInput.value)) {
                    e.preventDefault();
                    alert('Please wait for the replacement ZIP cloud upload to finish verifying before submitting.');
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

                // Clear native input to prevent browser from submitting full file body to PHP
                const zipInput = document.getElementById('projectZipInput');
                if (zipInput) zipInput.value = '';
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

        b2UploaderInstance.start(file, {{ $project->id }});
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
    }

    function updateTechCounter() {
        const count = document.querySelectorAll('.dm-tech-check-input:checked').length;
        const counter = document.getElementById('techSelectionCounter');
        if (counter) {
            counter.textContent = `${count} Selected`;
        }
    }
    window.updateTechCounter = updateTechCounter;

    // Realtime Polling for Analysis Status on Edit page (Stops when completed/failed)
    (function initAnalysisPolling() {
        const container = document.getElementById('dmProjectAnalysisContainer');
        if (!container) return;

        let currentStatus = container.getAttribute('data-status');
        if (currentStatus !== 'pending' && currentStatus !== 'processing') {
            return;
        }

        const projectId = "{{ $project->id }}";
        const statusUrl = "{{ route('developer.projects.analysis-status', $project->id) }}";
        let pollCount = 0;
        const maxPolls = 30; // Max 1.5 minutes (3s intervals)

        const intervalId = setInterval(async () => {
            pollCount++;
            if (pollCount > maxPolls) {
                clearInterval(intervalId);
                return;
            }

            try {
                const res = await fetch(statusUrl, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!res.ok) return;

                const data = await res.json();
                if (data.success && data.status) {
                    if (data.status === 'completed' || data.status === 'failed') {
                        clearInterval(intervalId);
                        container.setAttribute('data-status', data.status);

                        // Update Status Badge
                        const badgeContainer = document.getElementById('dmAnalysisStatusBadge');
                        if (badgeContainer) {
                            if (data.status === 'completed') {
                                badgeContainer.innerHTML = '<span class="badge bg-success text-white"><i class="bi bi-check-circle me-1"></i>Analysis Completed</span>';
                            } else {
                                badgeContainer.innerHTML = '<span class="badge bg-danger text-white"><i class="bi bi-x-circle me-1"></i>Analysis Failed</span>';
                            }
                        }

                        // Render newly detected technologies
                        const techContainer = document.getElementById('dmDetectedTechContainer');
                        if (techContainer && data.detected_technologies && data.detected_technologies.length > 0) {
                            techContainer.innerHTML = '';
                            data.detected_technologies.forEach(tech => {
                                const span = document.createElement('span');
                                span.className = 'dm-tech-detected-badge';
                                span.innerHTML = `
                                    <i class="bi bi-cpu"></i>
                                    <span>${escapeHtml(tech.name)}</span>
                                    ${tech.version ? `<span class="text-muted">(${escapeHtml(tech.version)})</span>` : ''}
                                    <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.65rem; border-radius: 4px;">${capitalize(tech.confidence)}</span>
                                    ${tech.technology_id ? `
                                        <button type="button" class="btn-add-stack" onclick="var el = document.getElementById('tech_edit_${tech.technology_id}'); if(el){ el.checked = true; el.dispatchEvent(new Event('change')); }" title="Confirm and select in stack">
                                            <i class="bi bi-plus-circle-fill"></i> Add to Stack
                                        </button>
                                    ` : ''}
                                `;
                                techContainer.appendChild(span);
                            });
                        }
                    }
                }
            } catch (err) {
                console.warn('Failed to poll analysis status:', err);
            }
        }, 3000);

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
        }

        function capitalize(str) {
            if (!str) return '';
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
    })();
</script>
@endpush
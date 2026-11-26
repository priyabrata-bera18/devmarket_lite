@extends('layouts.app')

@section('title', 'Suggest a Category — Developer Hub | DevMarket Lite')
@section('body_class', 'dm-page-category-suggest')

@push('styles')
{{-- Bootstrap Icons CDN --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Dedicated Developer Category Suggestions Stylesheet --}}
<link rel="stylesheet" href="{{ asset('assets/css/developer-category-suggestions.css') }}">
@endpush

@section('content')
<div class="dm-suggest-page">

    {{-- Subtle Ambient Background Mesh & Grid Glow --}}
    <div class="dm-ambient-mesh" aria-hidden="true">
        <div class="dm-glow-orb glow-primary"></div>
        <div class="dm-glow-orb glow-purple"></div>
        <div class="dm-ambient-grid"></div>
    </div>

    {{-- ======================================================================
         1. BREADCRUMB NAVIGATION: Dashboard -> Suggest Category
         ====================================================================== --}}
    <div class="dm-suggest-breadcrumb-wrap">
        <div class="container-xl">
            <nav aria-label="Breadcrumb navigation">
                <ol class="dm-suggest-breadcrumb m-0 p-0 list-unstyled">
                    <li class="dm-suggest-breadcrumb-item">
                        <a href="{{ route('developer.dashboard') }}" class="dm-suggest-breadcrumb-link">
                            <i class="bi bi-speedometer2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="dm-suggest-breadcrumb-separator" aria-hidden="true">
                        <i class="bi bi-chevron-right"></i>
                    </li>
                    <li class="dm-suggest-breadcrumb-item dm-suggest-breadcrumb-current" aria-current="page">
                        <i class="bi bi-tag"></i>
                        <span>Suggest Category</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- ======================================================================
         2. HEADER SECTION
         ====================================================================== --}}
    <header class="dm-suggest-header">
        <div class="container-xl">
            <div class="dm-suggest-badge">
                <span class="dm-suggest-badge-dot"></span>
                <span>Developer Marketplace Hub</span>
            </div>
            <h1 class="dm-suggest-title">
                Suggest a <span class="dm-gradient-text">Category</span>
            </h1>
            <p class="dm-suggest-subtitle">
                Propose a new taxonomy classification for developer solutions, tools, and code packages on DevMarket Lite.
            </p>
        </div>
    </header>

    {{-- ======================================================================
         3. MAIN CONTENT SECTION: Form & Guidelines
         ====================================================================== --}}
    <div class="container-xl position-relative z-2">

        {{-- Flash Notification Alerts --}}
        @if (session('success'))
            <div class="dm-flash-alert dm-flash-alert-success" role="alert" id="alertSuccess">
                <i class="bi bi-check-circle-fill dm-flash-icon"></i>
                <div class="dm-flash-content">
                    <strong>Success!</strong> {{ session('success') }}
                </div>
                <button type="button" class="btn-close ms-auto" aria-label="Close" onclick="this.parentElement.remove();"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="dm-flash-alert dm-flash-alert-error" role="alert" id="alertError">
                <i class="bi bi-exclamation-triangle-fill dm-flash-icon"></i>
                <div class="dm-flash-content">
                    <strong>Error:</strong> {{ session('error') }}
                </div>
                <button type="button" class="btn-close ms-auto" aria-label="Close" onclick="this.parentElement.remove();"></button>
            </div>
        @endif

        <div class="row g-4 align-items-start">
            {{-- Main Form Column --}}
            <div class="col-lg-8">
                <div class="dm-suggest-card" id="formCard">
                    <div class="dm-suggest-card-header">
                        <div class="dm-suggest-card-icon-wrap">
                            <i class="bi bi-folder-plus"></i>
                        </div>
                        <div>
                            <h2 class="dm-suggest-card-title">Category Details</h2>
                            <p class="dm-suggest-card-desc">Provide concise, accurate information for the proposed category</p>
                        </div>
                    </div>

                    <div class="dm-suggest-card-body">
                        {{-- Pending Administrator Review Notice --}}
                        <div class="dm-notice-card" role="note">
                            <div class="dm-notice-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div>
                                <h3 class="dm-notice-title">Review & Approval Notice</h3>
                                <p class="dm-notice-text">
                                    All category suggestions remain in <strong>Pending</strong> status upon submission. An administrator will review your proposal to verify that it meets taxonomy quality standards before it goes live across DevMarket Lite.
                                </p>
                            </div>
                        </div>

                        {{-- Suggestion Form --}}
                        <form action="{{ route('developer.categories.suggest.store') }}" method="POST" id="categorySuggestForm" enctype="multipart/form-data" novalidate>
                            @csrf

                            {{-- Field 0: Parent Category (Domain) --}}
                            <div class="dm-form-group">
                                <label for="parent_id" class="dm-form-label">
                                    <span>Classification Type / Parent Domain <span class="text-muted fw-normal">(Optional)</span></span>
                                </label>
                                <div class="dm-input-group">
                                    <i class="bi bi-diagram-3 dm-input-icon"></i>
                                    <select 
                                        name="parent_id" 
                                        id="parent_id" 
                                        class="dm-form-control @error('parent_id') is-invalid @enderror"
                                    >
                                        <option value="">-- Propose as Top-Level Main Category (Domain) --</option>
                                        @if(isset($approvedMainCategories))
                                            @foreach($approvedMainCategories as $mainCat)
                                                <option value="{{ $mainCat->id }}" {{ old('parent_id') == $mainCat->id ? 'selected' : '' }}>
                                                    Subcategory under: {{ $mainCat->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div id="parentHelp" class="dm-field-hint">
                                    <i class="bi bi-info-circle"></i>
                                    <span>Leave empty to propose a new top-level Main Category, or select an existing domain to propose a Subcategory.</span>
                                </div>
                                @error('parent_id')
                                    <div class="dm-error-feedback" id="parentError" role="alert">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            {{-- Field 1: Category Name --}}
                            <div class="dm-form-group">
                                <label for="category_name" class="dm-form-label">
                                    <span>Category Name <span class="text-danger">*</span></span>
                                    <span class="dm-char-counter" id="nameCounter">0 / 100</span>
                                </label>
                                <div class="dm-input-group">
                                    <i class="bi bi-tag dm-input-icon"></i>
                                    <input 
                                        type="text" 
                                        name="name" 
                                        id="category_name" 
                                        class="dm-form-control @error('name') is-invalid @enderror" 
                                        placeholder="e.g., Artificial Intelligence, Fintech, DevOps & CI/CD" 
                                        value="{{ old('name') }}" 
                                        maxlength="100" 
                                        required 
                                        autocomplete="off"
                                        aria-describedby="nameHelp @error('name') nameError @enderror"
                                    >
                                </div>
                                <div id="nameHelp" class="dm-field-hint">
                                    <i class="bi bi-info-circle"></i>
                                    <span>Must be unique, clear, and descriptive (up to 100 characters).</span>
                                </div>
                                @error('name')
                                    <div class="dm-error-feedback" id="nameError" role="alert">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            {{-- Field 2: Category Image (Optional) --}}
                            <div class="dm-form-group">
                                <label for="category_image" class="dm-form-label">
                                    <span>Category Image <span class="text-muted fw-normal">(Optional)</span></span>
                                    <span class="dm-char-counter">PNG, JPG, WebP, SVG &bull; Max 2MB</span>
                                </label>
                                
                                <div class="dm-suggest-image-dropzone" id="suggestImageDropzone">
                                    <input 
                                        type="file" 
                                        name="image" 
                                        id="category_image" 
                                        class="dm-suggest-file-input @error('image') is-invalid @enderror" 
                                        accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                                        aria-describedby="imageHelp @error('image') imageError @enderror"
                                    >
                                    <div class="dm-suggest-dropzone-inner">
                                        <div class="dm-suggest-preview-box" id="suggestPreviewBox">
                                            <i class="bi bi-image" id="suggestPlaceholderIcon"></i>
                                            <img src="" alt="Category preview" id="suggestPreviewImg" style="display: none;">
                                        </div>
                                        <div class="dm-suggest-dropzone-info">
                                            <div class="dm-suggest-dropzone-title">
                                                <span class="dm-dropzone-browse">Click to upload</span> or drag and drop
                                            </div>
                                            <div class="dm-suggest-dropzone-meta" id="suggestFileMeta">
                                                Recommended square icon or banner (e.g. 128x128px or 256x256px)
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button type="button" class="dm-suggest-remove-img-btn" id="suggestRemoveImgBtn" style="display: none;">
                                    <i class="bi bi-trash3"></i>
                                    <span>Remove selected image</span>
                                </button>

                                <div id="imageHelp" class="dm-field-hint">
                                    <i class="bi bi-info-circle"></i>
                                    <span>Visual brand or icon representing this category taxonomy.</span>
                                </div>
                                @error('image')
                                    <div class="dm-error-feedback" id="imageError" role="alert">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            {{-- Field 3: Description --}}
                            <div class="dm-form-group">
                                <label for="category_description" class="dm-form-label">
                                    <span>Description <span class="text-muted fw-normal">(Optional)</span></span>
                                    <span class="dm-char-counter" id="descCounter">0 / 1000</span>
                                </label>
                                <div class="dm-input-group">
                                    <i class="bi bi-card-text dm-input-icon dm-textarea-icon"></i>
                                    <textarea 
                                        name="description" 
                                        id="category_description" 
                                        class="dm-form-control dm-form-control-textarea @error('description') is-invalid @enderror" 
                                        rows="4" 
                                        placeholder="Explain what kind of codebases, templates, or developer assets belong under this category..."
                                        maxlength="1000"
                                        aria-describedby="descHelp @error('description') descError @enderror"
                                    >{{ old('description') }}</textarea>
                                </div>
                                <div id="descHelp" class="dm-field-hint">
                                    <i class="bi bi-info-circle"></i>
                                    <span>Help administrators evaluate scope and developer utility (maximum 1,000 characters).</span>
                                </div>
                                @error('description')
                                    <div class="dm-error-feedback" id="descError" role="alert">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            {{-- Actions Group --}}
                            <div class="dm-actions-group">
                                <a href="{{ route('developer.dashboard') }}" class="dm-btn-secondary" id="btnBackToDashboard">
                                    <i class="bi bi-arrow-left"></i>
                                    <span>Back to Dashboard</span>
                                </a>
                                <button type="submit" class="dm-btn-primary" id="btnSubmitSuggestion">
                                    <span>Submit Suggestion</span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Right Sidebar Guidance Column --}}
            <div class="col-lg-4">
                {{-- Taxonomy Guidance --}}
                <div class="dm-guide-card">
                    <h3 class="dm-guide-title">
                        <i class="bi bi-lightbulb text-warning"></i>
                        <span>Suggestion Tips</span>
                    </h3>
                    <ul class="dm-guide-list">
                        <li class="dm-guide-item">
                            <i class="bi bi-check2-circle"></i>
                            <div><strong>Broad yet focused:</strong> Aim for classifications that can hold at least 5-10 developer projects.</div>
                        </li>
                        <li class="dm-guide-item">
                            <i class="bi bi-check2-circle"></i>
                            <div><strong>Avoid duplicates:</strong> Check whether an existing category or sub-category already covers your concept.</div>
                        </li>
                        <li class="dm-guide-item">
                            <i class="bi bi-check2-circle"></i>
                            <div><strong>Clear naming:</strong> Use industry-standard terminology familiar to modern software developers.</div>
                        </li>
                    </ul>
                </div>

                {{-- Approval Workflow Timeline --}}
                <div class="dm-guide-card">
                    <h3 class="dm-guide-title">
                        <i class="bi bi-clock-history text-primary"></i>
                        <span>Approval Process</span>
                    </h3>
                    <div class="dm-status-flow">
                        <div class="dm-status-step active">
                            <div class="dm-status-step-title">1. Submission</div>
                            <p class="dm-status-step-desc">Your suggestion is sent and an automated admin notification is dispatched.</p>
                        </div>
                        <div class="dm-status-step">
                            <div class="dm-status-step-title">2. Administrator Review</div>
                            <p class="dm-status-step-desc">Staff evaluates taxonomic fit and checks for duplicate slugs.</p>
                        </div>
                        <div class="dm-status-step">
                            <div class="dm-status-step-title">3. Publishing</div>
                            <p class="dm-status-step-desc">Once approved, the category becomes available to all developers when publishing projects.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ======================================================================
             4. MY CATEGORY SUGGESTIONS SECTION
             ====================================================================== --}}
        <section class="dm-suggestions-section" id="mySuggestionsSection" aria-labelledby="headingMySuggestions">
            
            {{-- Section Heading --}}
            <div class="dm-section-heading-wrap">
                <div class="dm-section-badge">
                    <span class="dm-section-badge-dot"></span>
                    <span>PROPOSALS TRACKER</span>
                </div>
                <h2 class="dm-section-title" id="headingMySuggestions">
                    <i class="bi bi-clipboard-check text-primary"></i>
                    <span>My Category Suggestions</span>
                </h2>
                <p class="dm-section-subtitle">
                    Track the review status of your submitted category proposals.
                </p>
            </div>

            {{-- 4 Summary Metric Status Cards --}}
            <div class="dm-cat-stats-grid">
                {{-- Card 1: Total Suggestions --}}
                <div class="dm-cat-stat-card stat-total">
                    <div class="dm-stat-head">
                        <span class="dm-stat-label">Total Suggestions</span>
                        <div class="dm-stat-icon">
                            <i class="bi bi-collection-fill"></i>
                        </div>
                    </div>
                    <div class="dm-stat-body">
                        <div class="dm-stat-value">{{ number_format($totalSuggestionsCount) }}</div>
                    </div>
                    <div class="dm-stat-footer">
                        <i class="bi bi-folder-check text-primary"></i>
                        <span>Total proposals submitted</span>
                    </div>
                </div>

                {{-- Card 2: Pending Review --}}
                <div class="dm-cat-stat-card stat-pending">
                    <div class="dm-stat-head">
                        <span class="dm-stat-label">Pending Review</span>
                        <div class="dm-stat-icon">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                    <div class="dm-stat-body">
                        <div class="dm-stat-value">{{ number_format($pendingSuggestionsCount) }}</div>
                    </div>
                    <div class="dm-stat-footer">
                        <i class="bi bi-clock-history text-warning"></i>
                        <span>Awaiting staff evaluation</span>
                    </div>
                </div>

                {{-- Card 3: Approved --}}
                <div class="dm-cat-stat-card stat-approved">
                    <div class="dm-stat-head">
                        <span class="dm-stat-label">Approved</span>
                        <div class="dm-stat-icon">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                    </div>
                    <div class="dm-stat-body">
                        <div class="dm-stat-value">{{ number_format($approvedSuggestionsCount) }}</div>
                    </div>
                    <div class="dm-stat-footer">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span>Active in marketplace</span>
                    </div>
                </div>

                {{-- Card 4: Rejected --}}
                <div class="dm-cat-stat-card stat-rejected">
                    <div class="dm-stat-head">
                        <span class="dm-stat-label">Rejected</span>
                        <div class="dm-stat-icon">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>
                    </div>
                    <div class="dm-stat-body">
                        <div class="dm-stat-value">{{ number_format($rejectedSuggestionsCount) }}</div>
                    </div>
                    <div class="dm-stat-footer">
                        <i class="bi bi-slash-circle text-danger"></i>
                        <span>Not accepted into catalog</span>
                    </div>
                </div>
            </div>

            {{-- Suggestions Panel: Table or Empty State --}}
            <div class="dm-suggestions-panel">
                <div class="dm-panel-header">
                    <div class="dm-panel-title-wrap">
                        <i class="bi bi-list-check text-primary fs-5"></i>
                        <h3 class="dm-panel-title">Submitted Categories</h3>
                    </div>
                    <span class="dm-panel-badge">
                        {{ $totalSuggestionsCount }} {{ \Illuminate\Support\Str::plural('Proposal', $totalSuggestionsCount) }}
                    </span>
                </div>

                @if($mySuggestions->isNotEmpty())
                    <div class="dm-table-responsive">
                        <table class="dm-cat-table" aria-label="My Category Suggestions Listing">
                            <thead>
                                <tr>
                                    <th scope="col">Category Name</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Submitted Date</th>
                                    <th scope="col">Current Status</th>
                                    <th scope="col" class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mySuggestions as $suggestion)
                                    <tr>
                                        {{-- Category Name & Slug --}}
                                        <td>
                                            <div class="dm-cat-cell">
                                                <div class="dm-cat-cell-icon">
                                                    @if(!empty($suggestion->image_url))
                                                        <img src="{{ $suggestion->image_url }}" alt="{{ $suggestion->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">
                                                    @else
                                                        <i class="bi bi-tag-fill"></i>
                                                    @endif
                                                </div>
                                                <div class="dm-cat-cell-info">
                                                    <span class="dm-cat-cell-name">{{ $suggestion->name }}</span>
                                                    <span class="dm-cat-cell-slug">/{{ $suggestion->slug }}</span>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Description --}}
                                        <td>
                                            @if(!empty($suggestion->description))
                                                <div class="dm-cat-desc-cell" title="{{ $suggestion->description }}">
                                                    {{ \Illuminate\Support\Str::limit($suggestion->description, 110) }}
                                                </div>
                                            @else
                                                <span class="dm-cat-desc-cell empty">No rationale provided</span>
                                            @endif
                                        </td>

                                        {{-- Submitted Date --}}
                                        <td>
                                            <div class="dm-cat-date-cell">
                                                <span class="dm-date-main">{{ $suggestion->created_at ? $suggestion->created_at->format('M d, Y') : '—' }}</span>
                                                <span class="dm-date-sub">{{ $suggestion->created_at ? $suggestion->created_at->diffForHumans() : '' }}</span>
                                            </div>
                                        </td>

                                        {{-- Current Status & Message --}}
                                        <td>
                                            @if($suggestion->status === 'approved')
                                                <span class="dm-status-badge status-approved">
                                                    <span class="status-dot"></span>
                                                    <span>Approved</span>
                                                </span>
                                                <div class="dm-status-note approved-note">
                                                    <i class="bi bi-check-circle"></i>
                                                    <span>Your category suggestion has been approved.</span>
                                                </div>
                                            @elseif($suggestion->status === 'pending')
                                                <span class="dm-status-badge status-pending">
                                                    <span class="status-dot"></span>
                                                    <span>Pending</span>
                                                </span>
                                                <div class="dm-status-note pending-note">
                                                    <i class="bi bi-hourglass-split"></i>
                                                    <span>Waiting for administrator review.</span>
                                                </div>
                                            @elseif($suggestion->status === 'rejected')
                                                <span class="dm-status-badge status-rejected">
                                                    <span class="status-dot"></span>
                                                    <span>Rejected</span>
                                                </span>
                                                <div class="dm-status-note rejected-note">
                                                    <i class="bi bi-x-circle"></i>
                                                    <span>Proposal declined during admin review.</span>
                                                </div>
                                            @else
                                                <span class="dm-status-badge status-inactive">
                                                    <span class="status-dot"></span>
                                                    <span>{{ ucfirst($suggestion->status) }}</span>
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Action --}}
                                        <td class="text-end">
                                            @if($suggestion->status === 'approved')
                                                <a href="{{ route('categories.show', $suggestion->slug) }}" class="dm-cat-action-btn btn-view-approved" target="_blank" title="View live category page">
                                                    <span>Browse</span>
                                                    <i class="bi bi-box-arrow-up-right"></i>
                                                </a>
                                            @else
                                                <span class="dm-cat-action-btn btn-pending-hint" title="In review pipeline">
                                                    <i class="bi bi-lock-fill"></i>
                                                    <span>In Review</span>
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    {{-- Empty State when no suggestions submitted yet --}}
                    <div class="dm-empty-state-box">
                        <div class="dm-empty-icon-wrap">
                            <i class="bi bi-lightbulb"></i>
                        </div>
                        <h4 class="dm-empty-title">No Category Suggestions Yet</h4>
                        <p class="dm-empty-desc">
                            Have an idea for a missing category? Submit a proposal and track its progress here.
                        </p>
                        <button type="button" class="dm-btn-primary" id="btnFocusSuggestionForm">
                            <i class="bi bi-plus-circle"></i>
                            <span>Suggest a Category</span>
                        </button>
                    </div>
                @endif
            </div>
        </section>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Character counters for Category Name and Description
    const nameInput = document.getElementById('category_name');
    const nameCounter = document.getElementById('nameCounter');
    const descInput = document.getElementById('category_description');
    const descCounter = document.getElementById('descCounter');
    const form = document.getElementById('categorySuggestForm');
    const submitBtn = document.getElementById('btnSubmitSuggestion');
    const focusBtn = document.getElementById('btnFocusSuggestionForm');

    function updateCounter(input, counterElem, maxLen) {
        if (!input || !counterElem) return;
        const currentLength = input.value.length;
        counterElem.textContent = `${currentLength} / ${maxLen}`;
        if (currentLength >= maxLen) {
            counterElem.classList.add('text-danger');
        } else {
            counterElem.classList.remove('text-danger');
        }
    }

    if (nameInput && nameCounter) {
        updateCounter(nameInput, nameCounter, 100);
        nameInput.addEventListener('input', () => updateCounter(nameInput, nameCounter, 100));
    }

    if (descInput && descCounter) {
        updateCounter(descInput, descCounter, 1000);
        descInput.addEventListener('input', () => updateCounter(descInput, descCounter, 1000));
    }

    // Image Upload & Preview Handler
    const imageInput = document.getElementById('category_image');
    const imageDropzone = document.getElementById('suggestImageDropzone');
    const previewImg = document.getElementById('suggestPreviewImg');
    const placeholderIcon = document.getElementById('suggestPlaceholderIcon');
    const fileMeta = document.getElementById('suggestFileMeta');
    const removeImgBtn = document.getElementById('suggestRemoveImgBtn');

    function handleImageFile(file) {
        if (!file) return;

        if (!file.type.match(/^image\/(png|jpe?g|webp|svg\+xml)$/i)) {
            alert('Please select a valid image file (PNG, JPG, WebP, or SVG).');
            if (imageInput) imageInput.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('File size exceeds the 2MB limit. Please choose a smaller image.');
            if (imageInput) imageInput.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            if (previewImg) {
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
            }
            if (placeholderIcon) {
                placeholderIcon.style.display = 'none';
            }
            if (fileMeta) {
                fileMeta.textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                fileMeta.classList.add('text-primary', 'fw-semibold');
            }
            if (removeImgBtn) {
                removeImgBtn.style.display = 'inline-flex';
            }
        };
        reader.readAsDataURL(file);
    }

    if (imageInput) {
        imageInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                handleImageFile(this.files[0]);
            }
        });
    }

    if (removeImgBtn && imageInput) {
        removeImgBtn.addEventListener('click', function () {
            imageInput.value = '';
            if (previewImg) {
                previewImg.src = '';
                previewImg.style.display = 'none';
            }
            if (placeholderIcon) {
                placeholderIcon.style.display = 'block';
            }
            if (fileMeta) {
                fileMeta.textContent = 'Recommended square icon or banner (e.g. 128x128px or 256x256px)';
                fileMeta.classList.remove('text-primary', 'fw-semibold');
            }
            removeImgBtn.style.display = 'none';
        });
    }

    if (imageDropzone) {
        ['dragenter', 'dragover'].forEach(eventName => {
            imageDropzone.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                imageDropzone.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            imageDropzone.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                imageDropzone.classList.remove('dragover');
            });
        });

        imageDropzone.addEventListener('drop', function (e) {
            const dt = e.dataTransfer;
            if (dt && dt.files && dt.files[0]) {
                if (imageInput) {
                    imageInput.files = dt.files;
                }
                handleImageFile(dt.files[0]);
            }
        });
    }

    // Scroll to & focus form when clicking Empty State button
    if (focusBtn && nameInput) {
        focusBtn.addEventListener('click', function () {
            nameInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => nameInput.focus(), 400);
        });
    }

    // Submit state prevention
    if (form && submitBtn) {
        form.addEventListener('submit', function () {
            if (form.checkValidity()) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    <span>Submitting...</span>
                `;
            }
        });
    }
});
</script>
@endpush
@endsection

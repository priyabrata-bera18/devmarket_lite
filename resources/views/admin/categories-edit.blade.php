@extends('admin.layouts.app')

@section('title', 'Edit Category: ' . $category->name . ' | Admin Panel')

@push('styles')
{{-- Dedicated Admin Category Management Stylesheet --}}
<link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-categories.css') }}">
@endpush

@push('scripts')
{{-- Dedicated Admin Category Management Script --}}
<script src="{{ asset('assets/js/adminJS/admin-categories.js') }}"></script>
@endpush

@section('content')
<div class="dm-admin-categories-wrapper">

    {{-- ======================================================================
         1. BREADCRUMB
         ====================================================================== --}}
    <nav class="dm-admin-categories-breadcrumb" aria-label="Breadcrumb navigation">
        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}" title="Back to Admin Dashboard">
            <i class="fa-solid fa-house"></i>
            <span>Admin</span>
        </a>
        <span class="separator" aria-hidden="true">
            <i class="fa-solid fa-chevron-right"></i>
        </span>
        <a href="{{ route('admin.categories.index') }}" title="Back to Categories List">
            <span>Categories</span>
        </a>
        <span class="separator" aria-hidden="true">
            <i class="fa-solid fa-chevron-right"></i>
        </span>
        <span class="current" aria-current="page">Edit: {{ $category->name }}</span>
    </nav>

    {{-- ======================================================================
         2. PAGE HEADER
         ====================================================================== --}}
    <header class="dm-admin-categories-header">
        <div class="dm-admin-categories-header-text">
            <div class="dm-admin-categories-eyebrow">
                <span class="dm-admin-categories-eyebrow-dot"></span>
                <span>TAXONOMY CONFIGURATION</span>
            </div>
            <h1 class="dm-admin-categories-title">Edit Category</h1>
            <p class="dm-admin-categories-subtitle">
                Modify category metadata, SEO slug URL, and marketplace presentation icon.
            </p>
        </div>

        <div class="dm-admin-categories-header-actions">
            <a href="{{ route('admin.categories.index') }}" class="dm-category-btn-back">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to Categories</span>
            </a>
            @if(\Illuminate\Support\Facades\Route::has('categories.show') && $category->status === 'approved')
            <a href="{{ route('categories.show', $category->slug) }}" target="_blank" class="dm-category-btn-back" title="View Public Marketplace Page">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>View Public</span>
            </a>
            @endif
        </div>
    </header>

    {{-- ======================================================================
         3. EDIT CATEGORY FORM & METADATA GRID
         ====================================================================== --}}
    <form id="dmEditCategoryForm" action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="dm-category-edit-grid">
            {{-- Left Column: Form Fields Card --}}
            <div class="dm-category-edit-card">
                <div class="dm-category-edit-card-header">
                    <div class="dm-category-edit-card-icon">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h2 class="dm-category-edit-card-title">Category Information</h2>
                        <p class="dm-category-edit-card-subtitle">
                            Update the public details and taxonomy classification for this category.
                        </p>
                    </div>
                </div>

                <div class="dm-category-edit-card-body">
                    {{-- Row 0: Hierarchy / Parent Domain Category --}}
                    <div class="dm-category-form-group">
                        <label for="dmEditCategoryParentSelect" class="dm-category-form-label">
                            <span>Parent Domain Category</span>
                            <span class="dm-optional-tag">(Leave empty for Top-Level Main Domain)</span>
                        </label>
                        <div class="dm-category-input-wrap">
                            <i class="fa-solid fa-diagram-project dm-category-input-icon" aria-hidden="true"></i>
                            <select 
                                name="parent_id" 
                                id="dmEditCategoryParentSelect" 
                                class="dm-category-form-input {{ $errors->has('parent_id') ? 'is-invalid' : '' }}"
                            >
                                <option value="">-- None (Top-Level Main Category) --</option>
                                @if(isset($mainCategories))
                                    @foreach($mainCategories as $mainCat)
                                        @if($mainCat->id !== $category->id)
                                            <option value="{{ $mainCat->id }}" {{ (string)old('parent_id', $category->parent_id) === (string)$mainCat->id ? 'selected' : '' }}>
                                                Subcategory under: {{ $mainCat->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <span class="dm-category-form-hint">
                            Assigning a parent converts this into a subcategory under the chosen domain. Categories with existing children cannot be converted to subcategories.
                        </span>
                        @error('parent_id')
                        <div class="dm-category-form-error" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>

                    {{-- Row 1: Category Name --}}
                    <div class="dm-category-form-group">
                        <label for="dmEditCategoryNameInput" class="dm-category-form-label">
                            <span>Category Name</span>
                            <span class="dm-required-indicator" aria-hidden="true">*</span>
                        </label>
                        <div class="dm-category-input-wrap">
                            <i class="fa-solid fa-tag dm-category-input-icon" aria-hidden="true"></i>
                            <input
                                type="text"
                                name="name"
                                id="dmEditCategoryNameInput"
                                class="dm-category-form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                placeholder="e.g. Full-Stack Web Templates"
                                value="{{ old('name', $category->name) }}"
                                required
                                maxlength="100"
                                autocomplete="off">
                        </div>
                        @error('name')
                        <div class="dm-category-form-error" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>

                    {{-- Row 2: Slug Preview & Edit --}}
                    <div class="dm-category-form-group">
                        <div class="dm-category-label-with-hint">
                            <label for="dmEditCategorySlugInput" class="dm-category-form-label mb-0">
                                <span>URL Slug</span>
                                <span class="dm-required-indicator" aria-hidden="true">*</span>
                            </label>
                            <button type="button" class="dm-category-slug-toggle-btn" id="dmEditCategorySlugGenerateBtn" title="Sync slug with current name">
                                <i class="fa-solid fa-arrows-rotate"></i>
                                <span>Regenerate from Name</span>
                            </button>
                        </div>
                        <div class="dm-category-input-wrap dm-category-slug-wrap">
                            <span class="dm-category-slug-prefix">/categories/</span>
                            <input
                                type="text"
                                name="slug"
                                id="dmEditCategorySlugInput"
                                class="dm-category-form-input dm-category-slug-input {{ $errors->has('slug') ? 'is-invalid' : '' }}"
                                placeholder="full-stack-web-templates"
                                value="{{ old('slug', $category->slug) }}"
                                required
                                maxlength="120"
                                aria-label="URL slug">
                        </div>
                        @error('slug')
                        <div class="dm-category-form-error" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                        <span class="dm-category-form-hint">
                            Changing the slug changes public URLs. Existing links will point to the new slug.
                        </span>
                    </div>

                    {{-- Row 3: Category Image --}}
                    <div class="dm-category-form-group">
                        <div class="dm-category-label-with-hint">
                            <label for="dmEditCategoryImageInput" class="dm-category-form-label mb-0">
                                <span>Category Image</span>
                                <span class="dm-optional-tag">(Optional)</span>
                            </label>
                            <span class="dm-category-form-hint mb-0">PNG, JPG, WebP or SVG up to 2MB</span>
                        </div>

                        <div class="dm-category-image-dropzone" id="dmEditCategoryImageDropzone">
                            <input
                                type="file"
                                name="image"
                                id="dmEditCategoryImageInput"
                                class="dm-category-file-input-hidden {{ $errors->has('image') ? 'is-invalid' : '' }}"
                                accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml">
                            
                            <div class="dm-category-image-dropzone-content">
                                <div class="dm-category-image-preview-box" id="dmEditCategoryImagePreviewBox">
                                    @if($category->image_url)
                                        <img src="{{ $category->image_url }}" alt="{{ $category->name }} current image" id="dmEditCategoryImagePreviewImg">
                                        <i class="fa-solid fa-cloud-arrow-up" id="dmEditCategoryImagePlaceholderIcon" style="display: none;"></i>
                                    @else
                                        <i class="fa-solid fa-cloud-arrow-up" id="dmEditCategoryImagePlaceholderIcon"></i>
                                        <img src="" alt="Category preview" id="dmEditCategoryImagePreviewImg" style="display: none;">
                                    @endif
                                </div>
                                <div class="dm-category-image-dropzone-text">
                                    <div class="dm-category-image-prompt">
                                        <span class="dm-highlight">{{ $category->image_url ? 'Click to change image' : 'Click to upload' }}</span> or drag and drop
                                    </div>
                                    <div class="dm-category-image-hint" id="dmEditCategoryImageFileName">
                                        {{ $category->image ? 'Current: ' . $category->image : 'Square aspect ratio recommended (128x128px or 256x256px)' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="dm-category-remove-image-btn" id="dmEditCategoryRemoveImageBtn" style="display: none;">
                            <i class="fa-solid fa-arrow-rotate-left"></i>
                            <span>Cancel new file selection</span>
                        </button>

                        @error('image')
                        <div class="dm-category-form-error" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>

                    {{-- Row 4: Description --}}
                    <div class="dm-category-form-group mb-1">
                        <div class="dm-category-label-with-hint">
                            <label for="dmEditCategoryDescInput" class="dm-category-form-label mb-0">
                                <span>Description</span>
                                <span class="dm-optional-tag">(Optional)</span>
                            </label>
                            <span class="dm-category-char-counter" id="dmEditCategoryDescCounter">
                                <span id="dmEditCategoryDescCount">{{ strlen($category->description ?? '') }}</span>/500
                            </span>
                        </div>
                        <textarea
                            name="description"
                            id="dmEditCategoryDescInput"
                            class="dm-category-form-textarea {{ $errors->has('description') ? 'is-invalid' : '' }}"
                            rows="4"
                            maxlength="500"
                            placeholder="Briefly describe what kind of software or templates belong in this category...">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                        <div class="dm-category-form-error" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Right Column: Metadata & Actions Sidebar Card --}}
            <aside class="dm-category-edit-actions-card">
                <h3 class="dm-category-edit-actions-title">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Category Status</span>
                </h3>

                <ul class="dm-category-meta-list">
                    <li class="dm-category-meta-item">
                        <span class="dm-category-meta-label">Category ID</span>
                        <span class="dm-category-meta-value">#{{ $category->id }}</span>
                    </li>
                    <li class="dm-category-meta-item">
                        <span class="dm-category-meta-label">Current Status</span>
                        <span class="dm-category-meta-value">
                            @php
                            $status = strtolower($category->status ?? 'pending');
                            @endphp
                            @if($status === 'approved')
                            <span class="dm-category-status-badge status-approved">
                                <span class="dm-status-dot"></span>
                                <span>Approved</span>
                            </span>
                            @elseif($status === 'pending')
                            <span class="dm-category-status-badge status-pending">
                                <span class="dm-status-dot"></span>
                                <span>Pending</span>
                            </span>
                            @elseif($status === 'rejected')
                            <span class="dm-category-status-badge status-rejected">
                                <span class="dm-status-dot"></span>
                                <span>Rejected</span>
                            </span>
                            @else
                            <span class="dm-category-status-badge status-inactive">
                                <span class="dm-status-dot"></span>
                                <span>Inactive</span>
                            </span>
                            @endif
                        </span>
                    </li>
                    <li class="dm-category-meta-item">
                        <span class="dm-category-meta-label">Created At</span>
                        <span class="dm-category-meta-value">
                            {{ $category->created_at ? $category->created_at->format('M d, Y') : '—' }}
                        </span>
                    </li>
                    <li class="dm-category-meta-item">
                        <span class="dm-category-meta-label">Last Updated</span>
                        <span class="dm-category-meta-value">
                            {{ $category->updated_at ? $category->updated_at->format('M d, Y') : '—' }}
                        </span>
                    </li>
                </ul>

                {{-- Action Buttons --}}
                <div class="d-flex flex-column gap-2 mt-2">
                    <button type="submit" class="dm-category-btn-primary w-100 justify-content-center" id="dmEditCategorySubmitBtn">
                        <i class="fa-solid fa-check"></i>
                        <span>Update Category</span>
                    </button>

                    <a href="{{ route('admin.categories.index') }}" class="dm-category-btn-secondary w-100 text-center text-decoration-none">
                        Cancel
                    </a>
                </div>
            </aside>
        </div>
    </form>

</div>
@endsection

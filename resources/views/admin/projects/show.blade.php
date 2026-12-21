@extends('admin.layouts.app')

@section('title', $project->title . ' — Project Review | Admin Control Center')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/adminCSS/admin-projects.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/adminJS/admin-projects.js') }}"></script>
@endpush

@section('content')
<div class="dm-admin-projects-wrapper">

    {{-- Breadcrumb --}}
    <nav class="dm-admin-projects-breadcrumb" aria-label="Breadcrumb navigation">
        <a href="{{ route('admin.dashboard') }}" title="Back to Admin Dashboard">
            <i class="fa-solid fa-house"></i>
            <span>Admin</span>
        </a>
        <span class="separator" aria-hidden="true">
            <i class="fa-solid fa-chevron-right"></i>
        </span>
        <a href="{{ route('admin.projects.index') }}">Projects</a>
        <span class="separator" aria-hidden="true">
            <i class="fa-solid fa-chevron-right"></i>
        </span>
        <span class="current" aria-current="page">{{ \Illuminate\Support\Str::limit($project->title, 32) }}</span>
    </nav>

    {{-- Page Header --}}
    <header class="dm-admin-projects-header">
        <div class="dm-admin-projects-header-text">
            <div class="dm-admin-projects-eyebrow">
                <span class="dm-admin-projects-eyebrow-dot"></span>
                <span>PROJECT INSPECTION & AUDIT</span>
            </div>
            <h1 class="dm-admin-projects-title">{{ $project->title }}</h1>
            <p class="dm-admin-projects-subtitle">
                Inspect developer project details, category, assigned technologies, and gallery assets.
            </p>
        </div>

        <div class="dm-admin-projects-header-actions d-flex align-items-center gap-2">
            <span class="dm-status-badge dm-status-{{ $project->status }} fs-6 px-3 py-1.5">
                <span class="dm-status-dot"></span>
                <span>{{ ucfirst($project->status) }}</span>
            </span>

            {{-- Approve Button (if not approved) --}}
            @if($project->status !== 'approved')
                <form action="{{ route('admin.projects.update-status', $project->id) }}" method="POST" class="d-inline" onsubmit="return openAdminActionConfirmModal(event, this, 'Approve Project', 'Approve project &ldquo;{{ addslashes($project->title) }}&rdquo; and publish to marketplace?', 'Approve', 'btn-success');">
                    @csrf
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                        <i class="fa-solid fa-check me-1"></i> Approve Project
                    </button>
                </form>
            @endif

            {{-- Reject Button (Triggers Rejection Modal) --}}
            @if($project->status !== 'rejected')
                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#dmRejectProjectModal" data-project-id="{{ $project->id }}" data-project-title="{{ $project->title }}" data-action-url="{{ route('admin.projects.update-status', $project->id) }}">
                    <i class="fa-solid fa-ban me-1"></i> Reject Project
                </button>
            @endif

            {{-- Deactivate / Reactivate --}}
            @if($project->status === 'approved')
                <form action="{{ route('admin.projects.update-status', $project->id) }}" method="POST" class="d-inline" onsubmit="return openAdminActionConfirmModal(event, this, 'Deactivate Project', 'Deactivate project &ldquo;{{ addslashes($project->title) }}&rdquo;? It will be hidden from the public marketplace.', 'Deactivate', 'btn-secondary');">
                    @csrf
                    <input type="hidden" name="status" value="inactive">
                    <button type="submit" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="fa-solid fa-power-off me-1"></i> Deactivate
                    </button>
                </form>
            @elseif($project->status === 'inactive')
                <form action="{{ route('admin.projects.update-status', $project->id) }}" method="POST" class="d-inline" onsubmit="return openAdminActionConfirmModal(event, this, 'Reactivate Project', 'Reactivate project &ldquo;{{ addslashes($project->title) }}&rdquo;? It will be restored to live status.', 'Reactivate', 'btn-success');">
                    @csrf
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                        <i class="fa-solid fa-play me-1"></i> Reactivate
                    </button>
                </form>
            @endif

            {{-- Delete Project Action (Phase 4 Modal Trigger) --}}
            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#dmDeleteProjectModal">
                <i class="fa-solid fa-trash-can me-1"></i> Delete Project
            </button>

            <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Projects
            </a>
        </div>
    </header>

    {{-- Project Details Grid --}}
    <div class="dm-project-show-grid">
        {{-- Left / Main Content --}}
        <div>
            {{-- Overview Card --}}
            <div class="dm-project-card-section">
                <h2 class="dm-project-card-heading">
                    <i class="fa-solid fa-circle-info text-primary"></i>
                    <span>Project Overview</span>
                </h2>

                <div class="dm-project-info-row">
                    <span class="dm-project-info-label">Title</span>
                    <span class="dm-project-info-val">{{ $project->title }}</span>
                </div>
                <div class="dm-project-info-row">
                    <span class="dm-project-info-label">Slug</span>
                    <span class="dm-project-info-val text-muted font-monospace">{{ $project->slug }}</span>
                </div>
                <div class="dm-project-info-row">
                    <span class="dm-project-info-label">Category</span>
                    <span class="dm-project-info-val">{{ $project->category->name ?? 'Unassigned' }}</span>
                </div>
                <div class="dm-project-info-row">
                    <span class="dm-project-info-label">Price</span>
                    <span class="dm-project-info-val text-success">{{ $project->currency ?: 'INR' }} {{ number_format($project->price, 2) }}</span>
                </div>
                <div class="dm-project-info-row">
                    <span class="dm-project-info-label">Demo URL</span>
                    <span class="dm-project-info-val">
                        @if($project->demo_url)
                            <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="text-primary text-decoration-none">
                                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Live Preview
                            </a>
                        @else
                            <span class="text-muted">No live preview provided</span>
                        @endif
                    </span>
                </div>
                <div class="dm-project-info-row">
                    <span class="dm-project-info-label">Submission Date</span>
                    <span class="dm-project-info-val">{{ $project->created_at ? $project->created_at->format('M d, Y h:i A') : '—' }}</span>
                </div>
                @if($project->status === 'rejected' && !empty($project->rejection_reason))
                    <div class="alert alert-danger border-0 rounded-3 p-3 mt-3 mb-0">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-exclamation text-danger mt-1"></i>
                            <div>
                                <strong class="d-block text-danger">Current Rejection Reason:</strong>
                                <span class="small text-secondary">{{ $project->rejection_reason }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Description --}}
            <div class="dm-project-card-section">
                <h2 class="dm-project-card-heading">
                    <i class="fa-solid fa-align-left text-primary"></i>
                    <span>Description</span>
                </h2>
                <div class="text-secondary small leading-relaxed" style="max-height: 280px; overflow-y: auto;">
                    {!! nl2br(e($project->description ?: 'No description submitted.')) !!}
                </div>
            </div>

            {{-- Source Code ZIP & Cloud Storage Inspection (Phase 3) --}}
            <div class="dm-project-card-section" id="adminProjectSourceZipSection">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="dm-project-card-heading mb-0">
                        <i class="fa-solid fa-file-zipper text-primary"></i>
                        <span>Source Code Archive</span>
                    </h2>

                    @if(!empty($zipMetadata['has_zip']))
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2.5 py-1.5 rounded-pill" style="font-size: 0.74rem;">
                            <i class="fa-solid fa-circle-check me-1"></i> Archive Available
                        </span>
                    @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2.5 py-1.5 rounded-pill" style="font-size: 0.74rem;">
                            <i class="fa-solid fa-circle-xmark me-1"></i> No ZIP Attached
                        </span>
                    @endif
                </div>

                @if(!empty($zipMetadata['has_zip']))
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <span class="text-muted d-block small mb-1">Archive Name</span>
                                <span class="fw-semibold text-dark text-break" style="font-size: 0.9rem;">
                                    <i class="fa-solid fa-file-lines text-secondary me-1.5"></i>
                                    {{ $zipMetadata['filename'] ?: 'source-archive.zip' }}
                                </span>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block small mb-1">Archive Size</span>
                                <span class="fw-semibold text-dark" style="font-size: 0.9rem;">
                                    <i class="fa-solid fa-hard-drive text-secondary me-1.5"></i>
                                    {{ $zipMetadata['size_formatted'] ?: 'Size unavailable' }}
                                    @if($zipMetadata['size_bytes'])
                                        <small class="text-muted fw-normal">({{ number_format($zipMetadata['size_bytes']) }} bytes)</small>
                                    @endif
                                </span>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block small mb-1">Storage Storage Disk</span>
                                <span class="fw-semibold text-dark" style="font-size: 0.9rem;">
                                    @if($zipMetadata['disk'] === 'b2')
                                        <span class="badge bg-primary text-white px-2 py-1"><i class="fa-solid fa-cloud me-1"></i> Backblaze B2 (Cloud)</span>
                                    @else
                                        <span class="badge bg-secondary text-white px-2 py-1"><i class="fa-solid fa-server me-1"></i> Private Local Storage</span>
                                    @endif
                                </span>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block small mb-1">Storage Availability</span>
                                <span class="fw-semibold" style="font-size: 0.9rem;">
                                    @if($zipMetadata['exists_on_disk'])
                                        <span class="text-success"><i class="fa-solid fa-check-circle me-1"></i> Verified on Disk</span>
                                    @else
                                        <span class="text-warning"><i class="fa-solid fa-triangle-exclamation me-1"></i> Object Pending or Unreachable</span>
                                    @endif
                                </span>
                            </div>

                            @if($zipMetadata['b2_upload'])
                                <div class="col-12 pt-2 border-top">
                                    <div class="d-flex flex-wrap align-items-center gap-3 small text-muted">
                                        <span><i class="fa-solid fa-layer-group me-1"></i> Multipart Chunks: <strong>{{ $zipMetadata['b2_upload']->total_parts }}</strong> parts</span>
                                        <span><i class="fa-solid fa-clock-rotate-left me-1"></i> Upload Completed: <strong>{{ $zipMetadata['b2_upload']->completed_at ? $zipMetadata['b2_upload']->completed_at->format('M d, Y h:i A') : '—' }}</strong></span>
                                        <span><i class="fa-solid fa-shield-halved me-1"></i> Upload Status: <strong>{{ ucfirst($zipMetadata['b2_upload']->status) }}</strong></span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-1">
                        <div class="text-muted small">
                            <i class="fa-solid fa-shield-halved text-primary me-1"></i> Download is protected by Admin authentication and securely streamed.
                        </div>
                        <a href="{{ route('admin.projects.download-zip', $project->id) }}" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                            <i class="fa-solid fa-cloud-arrow-down me-1.5"></i> Download Source ZIP
                        </a>
                    </div>
                @else
                    <div class="p-4 bg-light rounded-3 border text-center">
                        <i class="fa-solid fa-box-open text-muted mb-2" style="font-size: 2rem;"></i>
                        <h6 class="fw-bold mb-1">No Source Archive Uploaded</h6>
                        <p class="text-muted small mb-0">The developer has not uploaded a source code ZIP archive for this submission.</p>
                    </div>
                @endif
            </div>

            {{-- Automated Code & Technology Analysis Inspection (Phase 3) --}}
            <div class="dm-project-card-section" id="adminProjectCodeAnalysisSection">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="dm-project-card-heading mb-0">
                        <i class="fa-solid fa-magnifying-glass-chart text-primary"></i>
                        <span>Automated Code Analysis</span>
                    </h2>

                    @if($project->analysis)
                        @if($project->analysis->status === 'completed')
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2.5 py-1.5 rounded-pill" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-circle-check me-1"></i> Analysis Completed
                            </span>
                        @elseif($project->analysis->status === 'processing')
                            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2.5 py-1.5 rounded-pill" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-spinner fa-spin me-1"></i> Processing Archive
                            </span>
                        @elseif($project->analysis->status === 'failed')
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2.5 py-1.5 rounded-pill" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i> Analysis Failed
                            </span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2.5 py-1.5 rounded-pill" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-clock me-1"></i> Analysis Pending
                            </span>
                        @endif
                    @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2.5 py-1.5 rounded-pill" style="font-size: 0.74rem;">
                            <i class="fa-solid fa-minus me-1"></i> No Analysis Record
                        </span>
                    @endif
                </div>

                @if($project->analysis)
                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between p-2.5 bg-light rounded-3 border mb-3 small">
                            <span class="text-muted"><i class="fa-solid fa-calendar-check me-1"></i> Scanned At:</span>
                            <span class="fw-semibold text-dark">{{ $project->analysis->scanned_at ? $project->analysis->scanned_at->format('M d, Y h:i A') : 'Pending scan execution' }}</span>
                        </div>

                        {{-- Error Banner if failed --}}
                        @if($project->analysis->status === 'failed' && !empty($project->analysis->error_message))
                            <div class="alert alert-danger border-0 rounded-3 p-3 mb-3">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fa-solid fa-circle-exclamation text-danger mt-1"></i>
                                    <div>
                                        <strong class="d-block text-danger">Analysis Error:</strong>
                                        <span class="small text-secondary">{{ $project->analysis->error_message }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Detected Technologies from Manifests --}}
                        <div class="mb-2">
                            <span class="text-muted d-block small mb-2 fw-semibold">
                                <i class="fa-solid fa-microchip me-1"></i> Automatically Detected Technologies:
                            </span>

                            @if(!empty($project->analysis->detected_technologies) && count($project->analysis->detected_technologies) > 0)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($project->analysis->detected_technologies as $detTech)
                                        @php
                                            $isArr = is_array($detTech);
                                            $techName = $isArr ? ($detTech['name'] ?? 'Unknown') : $detTech;
                                            $techCat = $isArr ? ($detTech['category'] ?? null) : null;
                                            $techConf = $isArr ? ($detTech['confidence'] ?? null) : null;
                                            $techVer = $isArr ? ($detTech['version'] ?? null) : null;
                                            $techVerType = $isArr ? ($detTech['version_type'] ?? null) : null;
                                            $techEvid = $isArr ? ($detTech['evidence'] ?? null) : null;
                                            $techIcon = $isArr ? ($detTech['icon'] ?? 'fa-solid fa-code') : 'fa-solid fa-code';
                                        @endphp
                                        <div class="card border shadow-sm p-2 bg-white" style="min-width: 180px; border-radius: 8px;">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <div class="d-flex align-items-center gap-1.5">
                                                    <i class="{{ $techIcon }} text-primary"></i>
                                                    <span class="fw-bold" style="font-size: 0.85rem;">{{ $techName }}</span>
                                                </div>
                                                @if($techConf)
                                                    <span class="badge @if($techConf === 'high') bg-success-subtle text-success border border-success-subtle @else bg-secondary-subtle text-secondary border border-secondary-subtle @endif" style="font-size: 0.65rem;">
                                                        {{ ucfirst($techConf) }}
                                                    </span>
                                                @endif
                                            </div>
                                            @if($techCat)
                                                <div class="text-muted" style="font-size: 0.72rem;">
                                                    <span class="fw-semibold">Category:</span> {{ $techCat }}
                                                </div>
                                            @endif
                                            @if($techVer)
                                                <div class="text-muted" style="font-size: 0.72rem;">
                                                    <span class="fw-semibold">Version:</span> ({{ $techVer }})
                                                    @if($techVerType && $techVerType !== 'unknown')
                                                        <span class="text-secondary small">({{ $techVerType }})</span>
                                                    @endif
                                                </div>
                                            @endif
                                            @if($techEvid)
                                                <div class="text-truncate text-secondary mt-1 pt-1 border-top" style="font-size: 0.68rem;" title="{{ $techEvid }}">
                                                    <i class="fa-solid fa-file-code me-1"></i>{{ $techEvid }}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($project->analysis->status === 'completed')
                                <p class="text-muted small mb-0 p-2 bg-light rounded-2 border">No standard package manifests (composer.json, package.json, requirements.txt, etc.) were found inside the ZIP root.</p>
                            @elseif($project->analysis->status === 'processing')
                                <p class="text-muted small mb-0 p-2 bg-light rounded-2 border"><i class="fa-solid fa-spinner fa-spin me-1 text-primary"></i> Archive scanner is currently inspecting source files.</p>
                            @else
                                <p class="text-muted small mb-0 p-2 bg-light rounded-2 border">Scan has not yet executed.</p>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="p-4 bg-light rounded-3 border text-center">
                        <i class="fa-solid fa-microchip text-muted mb-2" style="font-size: 2rem;"></i>
                        <h6 class="fw-bold mb-1">No Code Analysis Data</h6>
                        <p class="text-muted small mb-0">No automated code inspection record exists for this project.</p>
                    </div>
                @endif
            </div>

            {{-- Gallery & Screenshots --}}
            <div class="dm-project-card-section">
                <h2 class="dm-project-card-heading">
                    <i class="fa-solid fa-images text-primary"></i>
                    <span>Gallery Images ({{ $project->images->count() }})</span>
                </h2>

                <div class="d-flex flex-wrap gap-3">
                    @forelse($project->images as $img)
                        <div class="border rounded-3 p-1 position-relative bg-light" style="width: 140px;">
                            <img src="{{ asset('uploads/projects/' . $img->image_path) }}" alt="Gallery Image" class="rounded-2 w-100" style="height: 90px; object-fit: cover;">
                            @if($img->is_primary)
                                <span class="badge bg-primary position-absolute top-0 start-0 m-2" style="font-size: 0.65rem;">Primary</span>
                            @endif
                        </div>
                    @empty
                        @if($project->thumbnail_url)
                            <div class="border rounded-3 p-1 position-relative bg-light" style="width: 140px;">
                                <img src="{{ $project->thumbnail_url }}" alt="Thumbnail" class="rounded-2 w-100" style="height: 90px; object-fit: cover;">
                                <span class="badge bg-secondary position-absolute top-0 start-0 m-2" style="font-size: 0.65rem;">Thumbnail</span>
                            </div>
                        @else
                            <p class="text-muted small mb-0">No images uploaded for this project.</p>
                        @endif
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column / Developer & Tech Sidebar --}}
        <div>
            {{-- Developer Card --}}
            <div class="dm-project-card-section">
                <h2 class="dm-project-card-heading">
                    <i class="fa-solid fa-user-gear text-primary"></i>
                    <span>Developer</span>
                </h2>

                <div class="dm-project-info-row">
                    <span class="dm-project-info-label">Name</span>
                    <span class="dm-project-info-val">{{ $project->developer->name ?? 'Unknown' }}</span>
                </div>
                <div class="dm-project-info-row">
                    <span class="dm-project-info-label">Email</span>
                    <span class="dm-project-info-val">{{ $project->developer->email ?? '—' }}</span>
                </div>
                <div class="dm-project-info-row">
                    <span class="dm-project-info-label">Role</span>
                    <span class="dm-project-info-val text-capitalize">{{ $project->developer->role ?? '—' }}</span>
                </div>
                <div class="dm-project-info-row">
                    <span class="dm-project-info-label">Member Since</span>
                    <span class="dm-project-info-val">{{ $project->developer->created_at ? $project->developer->created_at->format('M Y') : '—' }}</span>
                </div>
                @if($project->developer)
                    <div class="mt-3">
                        <a href="{{ route('admin.users.show', $project->developer->id) }}" class="btn btn-sm btn-outline-primary w-100">
                            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Developer Profile
                        </a>
                    </div>
                @endif
            </div>

            {{-- Technologies Card --}}
            <div class="dm-project-card-section">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="dm-project-card-heading mb-0">
                        <i class="fa-solid fa-microchip text-primary"></i>
                        <span>Developer Stacks ({{ $project->technologies->count() }})</span>
                    </h2>
                </div>
                <p class="text-muted small mb-2">Technologies self-declared by the developer during submission:</p>

                <div class="d-flex flex-wrap gap-2">
                    @forelse($project->technologies as $tech)
                        <span class="badge bg-light text-dark border px-2.5 py-2 d-inline-flex align-items-center gap-1.5" style="font-size: 0.8rem;">
                            @if($tech->icon)
                                <i class="{{ $tech->icon }} text-primary"></i>
                            @endif
                            <span>{{ $tech->name }}</span>
                            @if($tech->status === 'inactive')
                                <span class="badge bg-secondary ms-1" style="font-size: 0.6rem;">Inactive</span>
                            @endif
                        </span>
                    @empty
                        <p class="text-muted small mb-0">No technologies assigned to this project.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Rejection Modal --}}
<div class="modal fade" id="dmRejectProjectModal" tabindex="-1" aria-labelledby="dmRejectProjectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <form action="{{ route('admin.projects.update-status', $project->id) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="rejected">

                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold text-danger" id="dmRejectProjectModalLabel">
                            <i class="fa-solid fa-triangle-exclamation me-1.5"></i> Reject Project
                        </h5>
                        <p class="text-muted small mb-0">
                            Rejecting <strong class="text-dark">{{ $project->title }}</strong>. Please provide a clear feedback reason for the developer.
                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="dmRejectionReasonShowInput" class="form-label fw-semibold small">
                            Rejection Reason / Feedback <span class="text-danger">*</span>
                        </label>
                        <textarea
                            name="rejection_reason"
                            id="dmRejectionReasonShowInput"
                            class="form-control"
                            rows="4"
                            maxlength="500"
                            placeholder="Specify clearly what issues need to be resolved before this project can be approved..."
                            required>{{ old('rejection_reason', $project->rejection_reason) }}</textarea>
                        <div class="d-flex justify-content-between mt-1.5">
                            <span class="small text-muted">Sent to developer notification center and displayed on project edit page.</span>
                            <span class="small text-muted" id="dmRejectionCharCountShow">0 / 500</span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold">
                        <i class="fa-solid fa-ban me-1.5"></i> Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal (Phase 4) --}}
<div class="modal fade" id="dmDeleteProjectModal" tabindex="-1" aria-labelledby="dmDeleteProjectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" onsubmit="const btn = document.getElementById('dmSubmitShowDeleteBtn'); if(btn){ btn.disabled = true; btn.innerHTML = '<i class=\'fa-solid fa-spinner fa-spin me-1.5\'></i> Deleting...'; }">
                @csrf
                @method('DELETE')

                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold text-danger" id="dmDeleteProjectModalLabel">
                            <i class="fa-solid fa-triangle-exclamation me-1.5"></i> Permanent Project Deletion
                        </h5>
                        <p class="text-muted small mb-0">
                            You are about to permanently delete <strong class="text-dark">{{ $project->title }}</strong>.
                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="alert alert-warning border-0 rounded-3 p-3 mb-0">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-exclamation text-warning mt-1"></i>
                            <div class="small">
                                <strong class="d-block text-dark mb-1">Warning: This action cannot be undone!</strong>
                                <span class="text-secondary d-block mb-1">&bull; Associated gallery images and thumbnails will be permanently unlinked.</span>
                                <span class="text-secondary d-block mb-1">&bull; The source code ZIP archive will be purged from physical/cloud storage.</span>
                                <span class="text-secondary d-block">&bull; Automated code analysis and technology associations will be removed.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold" id="dmSubmitShowDeleteBtn">
                        <i class="fa-solid fa-trash-can me-1.5"></i> Permanently Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@include('admin.projects.partials.documentation-review', ['project' => $project])

{{-- Reusable Action Confirmation Modal --}}
<div class="modal fade" id="dmAdminActionConfirmModal" tabindex="-1" aria-labelledby="dmAdminActionConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="dmAdminActionConfirmTitle">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 py-3">
                <p class="text-secondary mb-0" id="dmAdminActionConfirmMessage"></p>
            </div>
            <div class="modal-footer border-top-0 pt-0 pb-4 px-4 gap-2">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" id="dmAdminActionConfirmBtn">Confirm</button>
            </div>
        </div>
    </div>
</div>
<script>
    let _dmPendingActionForm = null;
    function openAdminActionConfirmModal(event, formEl, title, message, btnText, btnClass) {
        event.preventDefault();
        _dmPendingActionForm = formEl;
        document.getElementById('dmAdminActionConfirmTitle').textContent = title;
        document.getElementById('dmAdminActionConfirmMessage').innerHTML = message;
        const confirmBtn = document.getElementById('dmAdminActionConfirmBtn');
        confirmBtn.textContent = btnText || 'Confirm';
        confirmBtn.className = 'btn rounded-pill px-4 fw-semibold ' + (btnClass || 'btn-primary');
        const modalEl = document.getElementById('dmAdminActionConfirmModal');
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
        return false;
    }
    document.getElementById('dmAdminActionConfirmBtn')?.addEventListener('click', function () {
        if (_dmPendingActionForm) {
            const formToSubmit = _dmPendingActionForm;
            _dmPendingActionForm = null;
            formToSubmit.onsubmit = null;
            formToSubmit.submit();
        }
    });
</script>

@endsection

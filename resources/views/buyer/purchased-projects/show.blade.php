@extends('layouts.app')

@section('title', $project->title . ' — Documentation Center | DevMarket Lite')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush

@section('content')
@php
    $order = $orderItem->order;
    $doc = $project->documentation;
    $docFiles = $project->documentationFiles ?? collect();
    $readmeFile = $docFiles->firstWhere('file_type', 'readme');
    $pdfFile = $docFiles->firstWhere('file_type', 'pdf');
    $docScreenshots = $docFiles->where('file_type', 'screenshot');
    $techReq = is_array($doc?->technical_requirements) ? $doc->technical_requirements : [];
    $hasZip = !empty($project->source_zip);
@endphp

<div class="py-5" style="background: #f8fafc; min-height: 80vh;">
    <div class="container-xl">
        <div class="mb-4">
            <a href="{{ route('buyer.dashboard') }}" class="text-decoration-none text-secondary small fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Back to Buyer Dashboard
            </a>
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-2">
                <div>
                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill px-3 py-1 mb-2">
                        Verified Purchase &middot; {{ $order->order_number }}
                    </span>
                    <h1 class="h3 fw-bold text-dark mb-0">{{ $project->title }} — Documentation Center</h1>
                </div>
                @if($hasZip)
                    <a href="{{ route('orders.download', [$order->order_number, $project->id]) }}" class="btn btn-dark rounded-pill px-4 fw-semibold">
                        <i class="bi bi-download me-1"></i> Download Source Code
                    </a>
                @endif
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8 d-flex flex-column gap-4">
                <!-- Installation Guide -->
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h2 class="h5 fw-bold text-dark mb-3"><i class="bi bi-terminal text-primary me-2"></i>Installation Guide</h2>
                    @if(!empty($doc?->installation_guide))
                        <div class="small text-dark" style="line-height: 1.7;">{!! $doc->installation_guide !!}</div>
                    @else
                        <p class="text-secondary small mb-0 fst-italic">Installation guide was not provided by the developer.</p>
                    @endif
                </div>

                <!-- Universal Technical Requirements -->
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h2 class="h5 fw-bold text-dark mb-3"><i class="bi bi-cpu text-primary me-2"></i>Technical Requirements</h2>
                    @if(!empty($techReq))
                        <div class="row g-2 small">
                            @if(!empty($techReq['project_type']))
                                <div class="col-md-6"><strong>Project Type:</strong> {{ ucwords(str_replace('_', ' ', $techReq['project_type'])) }}</div>
                            @endif
                            @if(!empty($techReq['languages']) && is_array($techReq['languages']))
                                <div class="col-md-6"><strong>Languages:</strong> {{ collect($techReq['languages'])->map(fn($l) => trim(($l['name'] ?? '') . ' ' . ($l['version'] ?? '')))->filter()->implode(', ') }}</div>
                            @elseif(!empty($techReq['language']))
                                <div class="col-md-6"><strong>Language:</strong> {{ $techReq['language'] }} {{ $techReq['php_version'] ?? '' }}</div>
                            @endif
                            @if(!empty($techReq['frameworks']) && is_array($techReq['frameworks']))
                                <div class="col-md-6"><strong>Frameworks / Engines:</strong> {{ collect($techReq['frameworks'])->map(fn($f) => trim(($f['name'] ?? '') . ' ' . ($f['version'] ?? '')))->filter()->implode(', ') }}</div>
                            @elseif(!empty($techReq['framework']))
                                <div class="col-md-6"><strong>Framework:</strong> {{ $techReq['framework'] }} {{ $techReq['framework_version'] ?? '' }}</div>
                            @endif
                            @if(!empty($techReq['databases']) && is_array($techReq['databases']))
                                <div class="col-md-6"><strong>Database:</strong> {{ collect($techReq['databases'])->map(fn($d) => trim(($d['name'] ?? '') . ' ' . ($d['version'] ?? '')))->filter()->implode(', ') }}</div>
                            @elseif(!empty($techReq['database']))
                                <div class="col-md-6"><strong>Database:</strong> {{ $techReq['database'] }}</div>
                            @endif
                            @if(!empty($techReq['runtime']['platforms']) || !empty($techReq['runtime']['os']))
                                <div class="col-12"><strong>Platforms / OS:</strong> {{ collect([$techReq['runtime']['platforms'] ?? null, $techReq['runtime']['os'] ?? null])->filter()->implode(' · ') }}</div>
                            @endif
                            @if(!empty($techReq['hardware']['ram']) || !empty($techReq['hardware']['gpu']))
                                <div class="col-12"><strong>Hardware:</strong> {{ collect(['RAM: ' . ($techReq['hardware']['ram'] ?? ''), 'GPU: ' . ($techReq['hardware']['gpu'] ?? '')])->filter(fn($v) => !str_ends_with($v, ': '))->implode(' · ') }}</div>
                            @endif
                        </div>
                    @else
                        <p class="text-secondary small mb-0 fst-italic">No technical requirements specified.</p>
                    @endif
                </div>

                <!-- User Guide -->
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h2 class="h5 fw-bold text-dark mb-3"><i class="bi bi-book text-primary me-2"></i>User Guide</h2>
                    @if(!empty($doc?->user_guide))
                        <div class="small text-dark" style="line-height: 1.7;">{!! $doc->user_guide !!}</div>
                    @else
                        <p class="text-secondary small mb-0 fst-italic">User guide was not provided by the developer.</p>
                    @endif
                </div>

                <!-- Documentation Screenshots -->
                @if($docScreenshots->count() > 0)
                    <div class="bg-white border rounded-4 p-4 shadow-sm">
                        <h2 class="h5 fw-bold text-dark mb-3"><i class="bi bi-images text-primary me-2"></i>Documentation Screenshots</h2>
                        <div class="row g-3">
                            @foreach($docScreenshots as $shot)
                                <div class="col-6 col-md-4">
                                    <a href="{{ route('buyer.purchased-projects.documentation-files.download', [$project->id, $shot->id]) }}" target="_blank" rel="noopener noreferrer" class="d-block border rounded-3 p-2 bg-light text-decoration-none">
                                        <img src="{{ route('buyer.purchased-projects.documentation-files.download', [$project->id, $shot->id]) }}" alt="{{ $shot->original_name }}" class="img-fluid rounded-2 mb-1" style="max-height: 130px; object-fit: cover; width: 100%;">
                                        <div class="small text-truncate text-secondary">{{ $shot->original_name }}</div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Known Issues -->
                @if(!empty($doc?->known_issues))
                    <div class="bg-white border rounded-4 p-4 shadow-sm">
                        <h2 class="h5 fw-bold text-dark mb-3"><i class="bi bi-exclamation-circle text-warning me-2"></i>Known Issues &amp; Compatibility</h2>
                        <div class="small text-dark">{!! $doc->known_issues !!}</div>
                    </div>
                @endif
            </div>

            <!-- Right Sidebar: Purchase Info, Files, Video & Support -->
            <div class="col-lg-4 d-flex flex-column gap-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Purchase Information</h2>
                    <dl class="row small mb-0">
                        <dt class="col-5 text-secondary">Order #</dt>
                        <dd class="col-7 fw-bold">{{ $order->order_number }}</dd>
                        <dt class="col-5 text-secondary">Purchase Date</dt>
                        <dd class="col-7">{{ $order->paid_at?->format('M d, Y') ?? $order->created_at?->format('M d, Y') }}</dd>
                        <dt class="col-5 text-secondary">Developer</dt>
                        <dd class="col-7">{{ $project->developer?->name ?? 'Developer' }}</dd>
                    </dl>
                </div>

                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Documentation Files</h2>
                    <div class="d-flex flex-column gap-2 small">
                        @if($readmeFile)
                            <a href="{{ route('buyer.purchased-projects.documentation-files.download', [$project->id, $readmeFile->id]) }}" class="btn btn-outline-primary btn-sm rounded-pill text-start px-3">
                                <i class="bi bi-file-earmark-text me-1"></i> Download {{ $readmeFile->original_name }}
                            </a>
                        @else
                            <span class="text-secondary fst-italic">No README file attached.</span>
                        @endif

                        @if($pdfFile)
                            <a href="{{ route('buyer.purchased-projects.documentation-files.download', [$project->id, $pdfFile->id]) }}" class="btn btn-outline-danger btn-sm rounded-pill text-start px-3">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Download {{ $pdfFile->original_name }}
                            </a>
                        @else
                            <span class="text-secondary fst-italic">No PDF guide attached.</span>
                        @endif

                        @if(!empty($doc?->setup_video_url))
                            <a href="{{ $doc->setup_video_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm rounded-pill text-start px-3 mt-1">
                                <i class="bi bi-play-circle me-1"></i> Watch Setup Video ↗
                            </a>
                        @endif
                    </div>
                </div>

                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-2">Developer Support</h2>
                    <p class="small text-secondary mb-3">Need help setting up this project? Message the developer directly.</p>
                    <a href="{{ route('messages.index') }}" class="btn btn-outline-dark btn-sm rounded-pill w-100 fw-semibold">
                        <i class="bi bi-chat-dots me-1"></i> Open Messages
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

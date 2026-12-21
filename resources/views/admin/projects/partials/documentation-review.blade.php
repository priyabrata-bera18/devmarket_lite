@php
    $doc = $project->documentation;
    $docFiles = $project->documentationFiles ?? collect();
    $readmeFile = $docFiles->firstWhere('file_type', 'readme');
    $pdfFile = $docFiles->firstWhere('file_type', 'pdf');
    $docScreenshots = $docFiles->where('file_type', 'screenshot');
    $docReview = $project->documentationReview;
    $techReq = is_array($doc?->technical_requirements) ? $doc->technical_requirements : [];

    $hasAnyDoc = !empty($doc?->installation_guide)
        || !empty($techReq)
        || !empty($doc?->user_guide)
        || !empty($doc?->setup_video_url)
        || !empty($doc?->known_issues)
        || $docFiles->count() > 0;

    $checklistItems = [
        'install_clear' => 'Installation instructions are understandable.',
        'tech_appropriate' => 'Technical requirements are appropriate for the project type.',
        'versions_clear' => 'Required software versions are clearly mentioned where applicable.',
        'db_setup' => 'Database setup instructions are available where applicable.',
        'readme_valid' => 'README documentation is valid when provided.',
        'pdf_readable' => 'PDF documentation is readable when provided.',
        'video_works' => 'Setup video URL works when provided.',
        'screenshots_relevant' => 'Documentation screenshots are relevant when provided.',
        'issues_disclosed' => 'Known compatibility issues are disclosed where applicable.',
        'no_secrets' => 'Documentation does not expose sensitive credentials.',
    ];
    $savedChecklist = $docReview?->checklist ?? [];
@endphp

<div class="card border-0 shadow-sm rounded-4 mt-4" id="adminDocumentationReviewSection">
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-book-open text-primary"></i>
            <h2 class="h5 fw-bold mb-0">Project Documentation Review</h2>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($hasAnyDoc)
                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3 py-1">Documentation Available</span>
            @else
                <span class="badge bg-light text-secondary border rounded-pill px-3 py-1">Documentation Not Provided</span>
            @endif

            @if($docReview)
                @php
                    $revBadge = match($docReview->review_status) {
                        'reviewed' => 'bg-success-subtle text-success-emphasis border-success-subtle',
                        'needs_improvement' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                        default => 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle',
                    };
                    $revLabel = match($docReview->review_status) {
                        'reviewed' => 'Review Completed',
                        'needs_improvement' => 'Needs Improvement',
                        'not_provided' => 'Not Provided',
                        default => 'Pending Review',
                    };
                @endphp
                <span class="badge border rounded-pill px-3 py-1 {{ $revBadge }}">{{ $revLabel }}</span>
            @endif
        </div>
    </div>

    <div class="card-body p-4">
        <div class="row g-4">
            <!-- A. Installation Guide -->
            <div class="col-12">
                <h3 class="h6 fw-bold text-uppercase text-secondary mb-2">A. Installation Guide</h3>
                @if(!empty($doc?->installation_guide))
                    <div class="p-3 bg-light rounded-3 border small">{!! $doc->installation_guide !!}</div>
                @else
                    <p class="text-secondary small mb-0 fst-italic">Installation guide not provided by developer.</p>
                @endif
            </div>

            <!-- B. Universal Technical Requirements -->
            <div class="col-12">
                <h3 class="h6 fw-bold text-uppercase text-secondary mb-2">B. Universal Technical Requirements</h3>
                @if(!empty($techReq))
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="row g-2 small">
                            @if(!empty($techReq['project_type']))
                                <div class="col-md-4"><strong>Project Type:</strong> {{ ucwords(str_replace('_', ' ', $techReq['project_type'])) }}</div>
                            @endif
                            @if(!empty($techReq['languages']) && is_array($techReq['languages']))
                                <div class="col-md-4">
                                    <strong>Languages:</strong>
                                    {{ collect($techReq['languages'])->map(fn($l) => trim(($l['name'] ?? '') . ' ' . ($l['version'] ?? '')))->filter()->implode(', ') }}
                                </div>
                            @elseif(!empty($techReq['language']))
                                <div class="col-md-4"><strong>Language:</strong> {{ $techReq['language'] }} {{ $techReq['php_version'] ?? '' }}</div>
                            @endif
                            @if(!empty($techReq['frameworks']) && is_array($techReq['frameworks']))
                                <div class="col-md-4">
                                    <strong>Frameworks / Engines:</strong>
                                    {{ collect($techReq['frameworks'])->map(fn($f) => trim(($f['name'] ?? '') . ' ' . ($f['version'] ?? '')))->filter()->implode(', ') }}
                                </div>
                            @elseif(!empty($techReq['framework']))
                                <div class="col-md-4"><strong>Framework:</strong> {{ $techReq['framework'] }} {{ $techReq['framework_version'] ?? '' }}</div>
                            @endif
                            @if(!empty($techReq['runtime']['environment']) || !empty($techReq['runtime']['platforms']) || !empty($techReq['runtime']['os']))
                                <div class="col-md-6">
                                    <strong>Runtime / OS:</strong>
                                    {{ collect([$techReq['runtime']['environment'] ?? null, $techReq['runtime']['version'] ?? null, $techReq['runtime']['platforms'] ?? null, $techReq['runtime']['os'] ?? null])->filter()->implode(' · ') }}
                                </div>
                            @endif
                            @if(!empty($techReq['databases']) && is_array($techReq['databases']))
                                <div class="col-md-3">
                                    <strong>Database:</strong>
                                    {{ collect($techReq['databases'])->map(fn($d) => trim(($d['name'] ?? '') . ' ' . ($d['version'] ?? '')))->filter()->implode(', ') }}
                                </div>
                            @elseif(!empty($techReq['database']))
                                <div class="col-md-3"><strong>Database:</strong> {{ $techReq['database'] }}</div>
                            @endif
                            @if(!empty($techReq['hardware']['ram']) || !empty($techReq['hardware']['gpu']) || !empty($techReq['hardware']['storage']))
                                <div class="col-md-3">
                                    <strong>Hardware:</strong>
                                    {{ collect(['RAM: ' . ($techReq['hardware']['ram'] ?? ''), 'GPU: ' . ($techReq['hardware']['gpu'] ?? ''), 'Storage: ' . ($techReq['hardware']['storage'] ?? '')])->filter(fn($v) => !str_ends_with($v, ': '))->implode(' · ') }}
                                </div>
                            @endif
                            @if(!empty($techReq['other_requirements']) && is_array($techReq['other_requirements']))
                                <div class="col-12"><strong>Additional:</strong> {{ implode(', ', $techReq['other_requirements']) }}</div>
                            @elseif(!empty($techReq['other_dependencies']))
                                <div class="col-12"><strong>Dependencies:</strong> {{ $techReq['other_dependencies'] }}</div>
                            @endif
                        </div>
                    </div>
                @else
                    <p class="text-secondary small mb-0 fst-italic">No technical requirements provided.</p>
                @endif
            </div>

            <!-- C & D. Documentation Files (README & PDF) -->
            <div class="col-md-6">
                <h3 class="h6 fw-bold text-uppercase text-secondary mb-2">C. README Documentation</h3>
                @if($readmeFile)
                    <div class="p-2 border rounded-3 bg-light d-flex justify-content-between align-items-center small">
                        <span class="fw-semibold text-truncate">{{ $readmeFile->original_name }}</span>
                        <a href="{{ route('admin.projects.documentation-files.download', [$project->id, $readmeFile->id]) }}" class="btn btn-sm btn-outline-primary rounded-pill">Download README</a>
                    </div>
                @else
                    <p class="text-secondary small mb-0 fst-italic">No README file uploaded.</p>
                @endif
            </div>

            <div class="col-md-6">
                <h3 class="h6 fw-bold text-uppercase text-secondary mb-2">D. PDF Documentation</h3>
                @if($pdfFile)
                    <div class="p-2 border rounded-3 bg-light d-flex justify-content-between align-items-center small">
                        <span class="fw-semibold text-truncate">{{ $pdfFile->original_name }}</span>
                        <a href="{{ route('admin.projects.documentation-files.download', [$project->id, $pdfFile->id]) }}" class="btn btn-sm btn-outline-danger rounded-pill">Download PDF</a>
                    </div>
                @else
                    <p class="text-secondary small mb-0 fst-italic">No PDF documentation uploaded.</p>
                @endif
            </div>

            <!-- E & F. User Guide & Setup Video -->
            <div class="col-md-6">
                <h3 class="h6 fw-bold text-uppercase text-secondary mb-2">E. User Guide</h3>
                @if(!empty($doc?->user_guide))
                    <div class="p-3 bg-light rounded-3 border small">{!! $doc->user_guide !!}</div>
                @else
                    <p class="text-secondary small mb-0 fst-italic">User guide not provided.</p>
                @endif
            </div>

            <div class="col-md-6">
                <h3 class="h6 fw-bold text-uppercase text-secondary mb-2">F. Setup Video</h3>
                @if(!empty($doc?->setup_video_url))
                    <a href="{{ $doc->setup_video_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark rounded-pill">
                        Open Setup Video ↗
                    </a>
                @else
                    <p class="text-secondary small mb-0 fst-italic">No setup video URL provided.</p>
                @endif
            </div>

            <!-- G. Documentation Screenshots -->
            <div class="col-12">
                <h3 class="h6 fw-bold text-uppercase text-secondary mb-2">G. Documentation Screenshots</h3>
                @if($docScreenshots->count() > 0)
                    <div class="row g-3">
                        @foreach($docScreenshots as $shot)
                            <div class="col-6 col-md-3">
                                <div class="border rounded-3 p-2 bg-light text-center">
                                    <a href="{{ route('admin.projects.documentation-files.download', [$project->id, $shot->id]) }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ route('admin.projects.documentation-files.download', [$project->id, $shot->id]) }}"
                                             alt="{{ $shot->original_name }}"
                                             class="img-fluid rounded-2 mb-1"
                                             style="max-height: 120px; object-fit: cover;">
                                    </a>
                                    <div class="small text-truncate text-secondary">{{ $shot->original_name }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-secondary small mb-0 fst-italic">No documentation screenshots uploaded.</p>
                @endif
            </div>

            <!-- H. Known Issues -->
            @if(!empty($doc?->known_issues))
                <div class="col-12">
                    <h3 class="h6 fw-bold text-uppercase text-secondary mb-2">H. Known Issues &amp; Compatibility Notes</h3>
                    <div class="p-3 bg-light rounded-3 border small">{!! $doc->known_issues !!}</div>
                </div>
            @endif
        </div>

        <hr class="my-4">

        <!-- I. Review Checklist & Admin Feedback Form -->
        <form action="{{ route('admin.projects.documentation-review.store', $project->id) }}" method="POST">
            @csrf
            <h3 class="h6 fw-bold text-uppercase text-secondary mb-3">Documentation Review Checklist</h3>
            <div class="table-responsive mb-4">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Checklist Item</th>
                            <th style="width: 220px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($checklistItems as $key => $label)
                            @php $val = $savedChecklist[$key] ?? ($hasAnyDoc ? 'verified' : 'not_provided'); @endphp
                            <tr>
                                <td class="small">{{ $label }}</td>
                                <td>
                                    <select name="checklist[{{ $key }}]" class="form-select form-select-sm">
                                        <option value="verified" {{ $val === 'verified' ? 'selected' : '' }}>Verified</option>
                                        <option value="needs_improvement" {{ $val === 'needs_improvement' ? 'selected' : '' }}>Needs Improvement</option>
                                        <option value="not_provided" {{ $val === 'not_provided' ? 'selected' : '' }}>Not Provided</option>
                                        <option value="not_applicable" {{ $val === 'not_applicable' ? 'selected' : '' }}>Not Applicable</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="docReviewStatus" class="form-label small fw-semibold">Documentation Review Status</label>
                    <select name="review_status" id="docReviewStatus" class="form-select">
                        <option value="reviewed" {{ ($docReview?->review_status ?? '') === 'reviewed' ? 'selected' : '' }}>Mark Documentation as Reviewed</option>
                        <option value="needs_improvement" {{ ($docReview?->review_status ?? '') === 'needs_improvement' ? 'selected' : '' }}>Request Documentation Improvement</option>
                        <option value="not_provided" {{ ($docReview?->review_status ?? '') === 'not_provided' ? 'selected' : '' }}>Documentation Not Provided</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label for="docReviewFeedback" class="form-label small fw-semibold">Admin Documentation Feedback (sent to Developer if Improvement Requested)</label>
                    <textarea name="feedback" id="docReviewFeedback" rows="2" class="form-control" maxlength="2000" placeholder="Optional feedback on installation steps, versions, or files...">{{ old('feedback', $docReview?->feedback) }}</textarea>
                </div>
            </div>

            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-dark rounded-pill px-4 fw-semibold">Save Documentation Review</button>
            </div>
        </form>
    </div>
</div>

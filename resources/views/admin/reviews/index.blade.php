@extends('admin.layouts.app')

@section('title', 'Verified Reviews Moderation — Admin Panel')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/admin-reviews.css') }}?v=1">
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 fw-bold mb-1">Verified Reviews Moderation</h1>
            <p class="text-muted small mb-0">Monitor customer feedback, manage review visibility, and maintain marketplace quality.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold">{{ $totalReviews }} Total Reviews</span>
    </div>

    @if(session('success'))<div class="alert alert-success small">{{ session('success') }}</div>@endif

    {{-- 4 Dynamic Statistics Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="dm-rev-stat"><div class="small text-muted">Total Reviews</div><div class="h4 fw-bold mb-0">{{ $totalReviews }}</div><div class="text-muted" style="font-size:0.74rem;">All verified buyer reviews</div></div></div>
        <div class="col-6 col-lg-3"><div class="dm-rev-stat"><div class="small text-muted">Visible Reviews</div><div class="h4 fw-bold text-success mb-0">{{ $visibleReviews }}</div><div class="text-muted" style="font-size:0.74rem;">Shown publicly on listings</div></div></div>
        <div class="col-6 col-lg-3"><div class="dm-rev-stat"><div class="small text-muted">Hidden Reviews</div><div class="h4 fw-bold text-warning mb-0">{{ $hiddenReviews }}</div><div class="text-muted" style="font-size:0.74rem;">Hidden from public view</div></div></div>
        <div class="col-6 col-lg-3"><div class="dm-rev-stat"><div class="small text-muted">Average Rating</div><div class="h4 fw-bold text-primary mb-0">{{ number_format($avgRating, 2) }} <span class="text-warning">★</span></div><div class="text-muted" style="font-size:0.74rem;">Across all reviews</div></div></div>
    </div>

    {{-- Filter & Sort Toolbar --}}
    <form method="GET" class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4"><label class="form-label small mb-1">Search</label><input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Project, buyer, or review comment..."></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1">Visibility</label><select name="visibility" class="form-select form-select-sm"><option value="all" @selected($visibility==='all')>All</option><option value="visible" @selected($visibility==='visible')>Visible</option><option value="hidden" @selected($visibility==='hidden')>Hidden</option></select></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1">Rating</label><select name="rating" class="form-select form-select-sm"><option value="all" @selected($rating==='all')>All Stars</option>@for($s=5;$s>=1;$s--)<option value="{{ $s }}" @selected($rating===(string)$s)>{{ $s }} Star{{ $s>1?'s':'' }}</option>@endfor</select></div>
            <div class="col-6 col-md-2"><label class="form-label small mb-1">Sort</label><select name="sort" class="form-select form-select-sm"><option value="newest" @selected($sort==='newest')>Newest</option><option value="oldest" @selected($sort==='oldest')>Oldest</option><option value="highest" @selected($sort==='highest')>Highest Rating</option><option value="lowest" @selected($sort==='lowest')>Lowest Rating</option></select></div>
            <div class="col-6 col-md-2 d-flex gap-1"><button type="submit" class="btn btn-primary btn-sm flex-grow-1">Apply</button><a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a></div>
        </div>
    </form>

    {{-- Reviews Table --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Project</th><th>Buyer</th><th>Rating</th><th>Review</th><th>Visibility</th><th>Date</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($reviews as $rev)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($rev->project?->thumbnail_url)
                                        <img src="{{ $rev->project->thumbnail_url }}" alt="" class="dm-rev-thumb" onerror="this.outerHTML='<span class=\'dm-rev-thumb\'>&lt;/&gt;</span>'">
                                    @else
                                        <span class="dm-rev-thumb">&lt;/&gt;</span>
                                    @endif
                                    <span class="small fw-semibold">{{ $rev->project?->title ?? 'Deleted Project' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="dm-rev-avatar">{{ strtoupper(substr($rev->buyer?->name ?? 'B', 0, 1)) }}</span>
                                    <div>
                                        <div class="small fw-semibold">{{ $rev->buyer?->name ?? 'Buyer' }}</div>
                                        <div class="text-muted" style="font-size:0.74rem;">{{ $rev->buyer?->email ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="dm-rev-stars" title="{{ $rev->rating }} / 5">
                                    @for($i=1;$i<=5;$i++)
                                        <span class="{{ $i <= (int) $rev->rating ? '' : 'is-empty' }}">★</span>
                                    @endfor
                                    <span class="text-dark fw-semibold ms-1" style="font-size:0.78rem;">{{ number_format((float) $rev->rating, 1) }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="small text-muted dm-rev-comment">{{ $rev->comment ?: 'No comment provided.' }}</div>
                                @if($rev->comment && strlen($rev->comment) > 80)
                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" data-bs-toggle="modal" data-bs-target="#revModal{{ $rev->id }}">View full review</button>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $rev->is_hidden ? 'warning' : 'success' }}-subtle text-{{ $rev->is_hidden ? 'warning-emphasis' : 'success' }} rounded-pill px-2 py-1">
                                    {{ $rev->is_hidden ? 'Hidden' : 'Visible' }}
                                </span>
                            </td>
                            <td class="small text-muted text-nowrap" title="{{ $rev->created_at?->toDateTimeString() }}">{{ $rev->created_at?->format('M d, Y') }}</td>
                            <td class="text-end text-nowrap">
                                <form method="POST" action="{{ route('admin.reviews.toggle', $rev->id) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-{{ $rev->is_hidden ? 'success' : 'warning' }}" title="{{ $rev->is_hidden ? 'Show review' : 'Hide review' }}">
                                        {{ $rev->is_hidden ? 'Show' : 'Hide' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.reviews.destroy', $rev->id) }}" class="d-inline" onsubmit="return confirm('Permanently delete this review? This action cannot be undone.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete review">Delete</button>
                                </form>
                            </td>
                        </tr>

                        @if($rev->comment && strlen($rev->comment) > 80)
                            <div class="modal fade" id="revModal{{ $rev->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title h6 fw-bold">Full Review — {{ $rev->project?->title ?? 'Project' }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body small" style="line-height:1.65;">
                                            <div class="mb-2"><strong>{{ $rev->buyer?->name ?? 'Buyer' }}</strong> &middot; <span class="text-warning">{{ str_repeat('★', (int) $rev->rating) }}</span> ({{ number_format((float) $rev->rating, 1) }}/5)</div>
                                            <p class="mb-0 text-muted">{{ $rev->comment }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="h6 fw-semibold mb-1">No reviews found</div>
                                <p class="small mb-3">Try adjusting your search or filter criteria.</p>
                                <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Clear Filters</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reviews->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="small text-muted">Showing {{ $reviews->firstItem() }}–{{ $reviews->lastItem() }} of {{ $reviews->total() }}</div>
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

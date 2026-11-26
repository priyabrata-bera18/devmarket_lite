@extends('admin.layouts.app')

@section('title', 'Reviews Moderation | Admin Control Center')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold mb-0">Verified Reviews Moderation</h1>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Search</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Project, buyer, or comment...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Visibility</label>
                    <select name="visibility" class="form-select">
                        <option value="all" {{ $visibility === 'all' ? 'selected' : '' }}>All</option>
                        <option value="visible" {{ $visibility === 'visible' ? 'selected' : '' }}>Visible</option>
                        <option value="hidden" {{ $visibility === 'hidden' ? 'selected' : '' }}>Hidden</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-dark fw-semibold">Filter</button>
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Project</th>
                        <th>Buyer</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td class="fw-semibold">{{ $review->project?->title ?? '—' }}</td>
                            <td>
                                <div>{{ $review->buyer?->name ?? 'Unknown' }}</div>
                                <div class="small text-secondary">{{ $review->buyer?->email ?? '' }}</div>
                            </td>
                            <td class="fw-bold">{{ $review->rating }} / 5</td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($review->comment ?? '—', 80) }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $review->is_hidden ? 'bg-secondary-subtle text-secondary-emphasis' : 'bg-success-subtle text-success-emphasis' }}">
                                    {{ $review->is_hidden ? 'Hidden' : 'Visible' }}
                                </span>
                            </td>
                            <td class="small text-secondary">{{ $review->created_at?->format('M d, Y') }}</td>
                            <td class="text-end">
                                <form action="{{ route('admin.reviews.toggle', $review->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill">
                                        {{ $review->is_hidden ? 'Unhide' : 'Hide' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">No reviews found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reviews->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

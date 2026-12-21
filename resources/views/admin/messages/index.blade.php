@extends('admin.layouts.app')

@section('title', 'Messages & Support — Admin Panel')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/admin-messages.css') }}?v=1">
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 fw-bold mb-1">Messages &amp; Support Center</h1>
            <p class="text-muted small mb-0">Monitor Buyer ↔ Developer conversations and manage support status.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Total Conversations</div><div class="h4 fw-bold mb-0">{{ $totalConversations }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Unread Conversations</div><div class="h4 fw-bold text-primary mb-0">{{ $unreadConversations }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Open</div><div class="h4 fw-bold text-warning mb-0">{{ $openConversations }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Resolved</div><div class="h4 fw-bold text-success mb-0">{{ $resolvedConversations }}</div></div></div>
    </div>

    <form method="GET" class="card border-0 shadow-sm p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4"><label class="form-label small mb-1">Search</label><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Buyer, developer, or project..."></div>
            <div class="col-md-2"><label class="form-label small mb-1">Status</label><select name="status" class="form-select form-select-sm"><option value="">All</option><option value="open" @selected(request('status')==='open')>Open</option><option value="pending" @selected(request('status')==='pending')>Pending</option><option value="resolved" @selected(request('status')==='resolved')>Resolved</option></select></div>
            <div class="col-md-2"><label class="form-label small mb-1">Priority</label><select name="priority" class="form-select form-select-sm"><option value="">All</option><option value="normal" @selected(request('priority')==='normal')>Normal</option><option value="high" @selected(request('priority')==='high')>High</option><option value="urgent" @selected(request('priority')==='urgent')>Urgent</option></select></div>
            <div class="col-md-2"><div class="form-check mt-3"><input class="form-check-input" type="checkbox" name="unread" value="1" id="unreadOnly" @checked(request('unread')==='1')><label class="form-check-label small" for="unreadOnly">Unread only</label></div></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">Filter</button></div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>ID</th><th>Buyer</th><th>Developer</th><th>Project</th><th>Latest Message</th><th>Status</th><th>Priority</th><th>Activity</th><th></th></tr></thead>
                <tbody>
                    @forelse($conversations as $conv)
                        <tr>
                            <td class="small fw-semibold">#{{ $conv->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="dm-msg-avatar buyer">{{ strtoupper(substr($conv->buyer?->name ?? 'B', 0, 1)) }}</span>
                                    <span class="small fw-semibold">{{ $conv->buyer?->name ?? '—' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="dm-msg-avatar developer">{{ strtoupper(substr($conv->developer?->name ?? 'D', 0, 1)) }}</span>
                                    <span class="small fw-semibold">{{ $conv->developer?->name ?? '—' }}</span>
                                </div>
                            </td>
                            <td class="small">{{ $conv->project?->title ?? 'General' }}</td>
                            <td class="small text-muted" style="max-width:220px;">
                                <div class="text-truncate">{{ $conv->latestMessage?->body ?? 'No messages' }}</div>
                                @if($conv->unread_count > 0)
                                    <span class="badge bg-primary rounded-pill">{{ $conv->unread_count }} unread</span>
                                @endif
                            </td>
                            <td><span class="badge bg-{{ ($conv->support_status ?? 'open') === 'resolved' ? 'success' : (($conv->support_status ?? 'open') === 'pending' ? 'warning' : 'primary') }}-subtle text-{{ ($conv->support_status ?? 'open') === 'resolved' ? 'success' : (($conv->support_status ?? 'open') === 'pending' ? 'warning' : 'primary') }}">{{ ucfirst($conv->support_status ?? 'open') }}</span></td>
                            <td><span class="badge bg-{{ ($conv->priority ?? 'normal') === 'urgent' ? 'danger' : (($conv->priority ?? 'normal') === 'high' ? 'warning' : 'secondary') }}-subtle text-{{ ($conv->priority ?? 'normal') === 'urgent' ? 'danger' : (($conv->priority ?? 'normal') === 'high' ? 'warning' : 'secondary') }}">{{ ucfirst($conv->priority ?? 'normal') }}</span></td>
                            <td class="small text-muted text-nowrap">{{ ($conv->last_message_at ?? $conv->updated_at)?->diffForHumans() }}</td>
                            <td><a href="{{ route('admin.messages.show', $conv->id) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">No conversations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($conversations->hasPages())<div class="card-footer bg-white">{{ $conversations->links() }}</div>@endif
    </div>
</div>
@endsection

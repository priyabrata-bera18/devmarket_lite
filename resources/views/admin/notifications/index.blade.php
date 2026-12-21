@extends('admin.layouts.app')

@section('title', 'Notifications & Announcements — Admin Panel')

@section('content')
<div class="container-fluid py-4">
    <h1 class="h4 fw-bold mb-4">Notifications &amp; Global Announcements</h1>

    @if(session('success'))<div class="alert alert-success small">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger small">{{ session('error') }}</div>@endif

    <div class="row g-3 mb-4">
        <div class="col-4"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Total Bell Notifications</div><div class="h4 fw-bold mb-0">{{ $total }}</div></div></div>
        <div class="col-4"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Read</div><div class="h4 fw-bold text-success mb-0">{{ $read }}</div></div></div>
        <div class="col-4"><div class="card border-0 shadow-sm p-3"><div class="small text-muted">Unread</div><div class="h4 fw-bold text-warning mb-0">{{ $unread }}</div></div></div>
    </div>

    <div class="card border-0 shadow-sm p-4 mb-4">
        <h2 class="h6 fw-bold mb-3">Create Announcement / Send Notification</h2>
        <form method="POST" action="{{ route('admin.notifications.send') }}" class="row g-3">
            @csrf
            <div class="col-md-6"><label class="form-label small">Title</label><input type="text" name="title" class="form-control form-control-sm" required maxlength="140"></div>
            <div class="col-md-3"><label class="form-label small">Type</label><select name="type" class="form-select form-select-sm"><option value="general_announcement">General Announcement</option><option value="project_update">Project Update</option><option value="maintenance_notice">Maintenance Notice</option><option value="security_notice">Security Notice</option><option value="marketplace_announcement">Marketplace Announcement</option></select></div>
            <div class="col-md-3"><label class="form-label small">Priority</label><select name="priority" class="form-select form-select-sm"><option value="normal">Normal</option><option value="important">Important</option><option value="urgent">Urgent</option></select></div>
            <div class="col-md-6"><label class="form-label small">Message</label><textarea name="message" rows="2" class="form-control form-control-sm" required maxlength="1000"></textarea></div>
            <div class="col-md-3"><label class="form-label small">Audience</label><select name="audience" class="form-select form-select-sm"><option value="everyone">Everyone</option><option value="buyers">All Buyers</option><option value="developers">All Developers</option><option value="user">Specific User</option></select></div>
            <div class="col-md-3"><label class="form-label small">Display Location</label><select name="display_location" class="form-select form-select-sm"><option value="both">Banner + Notification Bell</option><option value="banner">Website Banner Only</option><option value="bell">Notification Bell Only</option></select></div>
            <div class="col-md-3"><label class="form-label small">Status</label><select name="status" class="form-select form-select-sm"><option value="published">Published</option><option value="draft">Draft</option><option value="scheduled">Scheduled</option></select></div>
            <div class="col-md-3"><label class="form-label small">Starts At (optional)</label><input type="datetime-local" name="starts_at" class="form-control form-control-sm"></div>
            <div class="col-md-3"><label class="form-label small">Expires At (optional)</label><input type="datetime-local" name="expires_at" class="form-control form-control-sm"></div>
            <div class="col-md-3"><label class="form-label small">Specific User (optional)</label><select name="user_id" class="form-select form-select-sm"><option value="">—</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }} ({{ $u->role }})</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label small">Internal URL (optional, must start with /)</label><input type="text" name="url" class="form-control form-control-sm" placeholder="/projects"></div>
            <div class="col-md-6 d-flex align-items-end gap-3">
                <div class="form-check"><input class="form-check-input" type="checkbox" name="is_dismissible" value="1" id="isDismissible" checked><label class="form-check-label small" for="isDismissible">Dismissible</label></div>
                <button type="submit" class="btn btn-primary btn-sm px-4">Save &amp; Send</button>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold small">Announcements Management</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Title</th><th>Type</th><th>Audience</th><th>Location</th><th>Priority</th><th>Status</th><th>Expires</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($announcements as $ann)
                        <tr>
                            <td class="small fw-semibold">{{ $ann->title }}</td>
                            <td class="small text-muted">{{ $ann->type }}</td>
                            <td class="small">{{ ucfirst($ann->audience) }}</td>
                            <td class="small">{{ ucfirst($ann->display_location) }}</td>
                            <td><span class="badge bg-{{ $ann->priority === 'urgent' ? 'danger' : ($ann->priority === 'important' ? 'warning' : 'secondary') }}-subtle text-{{ $ann->priority === 'urgent' ? 'danger' : ($ann->priority === 'important' ? 'warning' : 'secondary') }}">{{ ucfirst($ann->priority) }}</span></td>
                            <td><span class="badge bg-{{ $ann->status === 'published' ? 'success' : 'secondary' }}-subtle text-{{ $ann->status === 'published' ? 'success' : 'secondary' }}">{{ ucfirst($ann->status) }}</span></td>
                            <td class="small text-muted">{{ $ann->expires_at?->format('M d, Y H:i') ?? 'Never' }}</td>
                            <td class="text-nowrap">
                                @if($ann->status !== 'published')
                                    <form method="POST" action="{{ route('admin.announcements.publish', $ann->id) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-success">Publish</button></form>
                                @else
                                    <form method="POST" action="{{ route('admin.announcements.unpublish', $ann->id) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-warning">Unpublish</button></form>
                                @endif
                                <form method="POST" action="{{ route('admin.announcements.destroy', $ann->id) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No announcements created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($announcements->hasPages())<div class="card-footer bg-white">{{ $announcements->links() }}</div>@endif
    </div>
</div>
@endsection

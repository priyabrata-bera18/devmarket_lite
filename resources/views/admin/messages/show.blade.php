@extends('admin.layouts.app')

@section('title', 'Conversation #' . $conversation->id . ' — Admin Panel')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/admin-messages.css') }}?v=1">
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-outline-secondary">&larr; Back to Inbox</a>
        <form method="POST" action="{{ route('admin.messages.status', $conversation->id) }}" class="d-flex flex-wrap gap-2 align-items-center">
            @csrf @method('PATCH')
            <select name="support_status" class="form-select form-select-sm" style="width:auto;">
                <option value="open" @selected(($conversation->support_status ?? 'open')==='open')>Open</option>
                <option value="pending" @selected(($conversation->support_status ?? 'open')==='pending')>Pending</option>
                <option value="resolved" @selected(($conversation->support_status ?? 'open')==='resolved')>Resolved</option>
            </select>
            <select name="priority" class="form-select form-select-sm" style="width:auto;">
                <option value="normal" @selected(($conversation->priority ?? 'normal')==='normal')>Normal</option>
                <option value="high" @selected(($conversation->priority ?? 'normal')==='high')>High</option>
                <option value="urgent" @selected(($conversation->priority ?? 'normal')==='urgent')>Urgent</option>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Update</button>
        </form>
    </div>

    @if(session('success'))<div class="alert alert-success small">{{ session('success') }}</div>@endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="dm-chat-shell shadow-sm">
                <div class="p-3 border-bottom bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h1 class="h6 fw-bold mb-0">Conversation #{{ $conversation->id }} &middot; {{ $conversation->project?->title ?? 'General Inquiry' }}</h1>
                        <div class="small text-muted">{{ $conversation->messages->count() }} messages &middot; Last activity {{ ($conversation->last_message_at ?? $conversation->updated_at)?->diffForHumans() }}</div>
                    </div>
                    <span class="badge bg-{{ ($conversation->support_status ?? 'open') === 'resolved' ? 'success' : (($conversation->support_status ?? 'open') === 'pending' ? 'warning' : 'primary') }}-subtle text-{{ ($conversation->support_status ?? 'open') === 'resolved' ? 'success' : (($conversation->support_status ?? 'open') === 'pending' ? 'warning' : 'primary') }}">
                        {{ ucfirst($conversation->support_status ?? 'open') }}
                    </span>
                </div>

                <div class="dm-chat-body">
                    @forelse($conversation->messages as $msg)
                        @php
                            $isDev = (int) $msg->sender_id === (int) $conversation->developer_id;
                            $senderRole = $isDev ? 'Developer' : 'Buyer';
                            $senderName = $msg->sender?->name ?? $senderRole;
                            $avatarClass = $isDev ? 'developer' : 'buyer';
                        @endphp
                        <div class="dm-bubble-row {{ $isDev ? 'is-developer' : 'is-buyer' }}">
                            <span class="dm-msg-avatar {{ $avatarClass }}">{{ strtoupper(substr($senderName, 0, 1)) }}</span>
                            <div>
                                <div class="dm-bubble-meta {{ $isDev ? 'text-end' : '' }}">
                                    <strong>{{ $senderName }}</strong> ({{ $senderRole }}) &middot; {{ $msg->created_at?->format('M d, Y H:i') }}
                                </div>
                                <div class="dm-bubble">{{ $msg->body }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted small py-5">No messages in this conversation yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <aside class="col-lg-4">
            <div class="card border-0 shadow-sm p-3 mb-3">
                <h2 class="h6 fw-bold mb-2">Buyer Information</h2>
                <div class="small"><strong>Name:</strong> {{ $conversation->buyer?->name ?? '—' }}</div>
                <div class="small"><strong>Email:</strong> {{ $conversation->buyer?->email ?? '—' }}</div>
                <div class="small"><strong>Role:</strong> Buyer</div>
            </div>
            <div class="card border-0 shadow-sm p-3 mb-3">
                <h2 class="h6 fw-bold mb-2">Developer Information</h2>
                <div class="small"><strong>Name:</strong> {{ $conversation->developer?->name ?? '—' }}</div>
                <div class="small"><strong>Email:</strong> {{ $conversation->developer?->email ?? '—' }}</div>
                <div class="small"><strong>Role:</strong> Developer</div>
            </div>
            @if($conversation->project)
                <div class="card border-0 shadow-sm p-3">
                    <h2 class="h6 fw-bold mb-2">Project Information</h2>
                    <div class="small"><strong>Title:</strong> {{ $conversation->project->title }}</div>
                    <div class="small"><strong>ID:</strong> #{{ $conversation->project->id }}</div>
                    <div class="small mb-2"><strong>Status:</strong> {{ ucfirst((string) $conversation->project->status) }}</div>
                    <a href="{{ route('admin.projects.show', $conversation->project->id) }}" class="btn btn-sm btn-outline-primary w-100">View Project &rarr;</a>
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection

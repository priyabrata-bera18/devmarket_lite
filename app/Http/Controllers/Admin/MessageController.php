<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $query = Conversation::with([
            'buyer:id,name,email,role',
            'developer:id,name,email,role',
            'project:id,title,slug,status',
            'latestMessage',
        ])
            ->withCount('messages')
            ->withCount(['messages as unread_count' => fn ($q) => $q->whereNull('read_at')])
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at');

        if ($search = trim((string) $request->query('search', ''))) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereHas('buyer', fn ($bq) => $bq->where('name', 'like', $like)->orWhere('email', 'like', $like))
                    ->orWhereHas('developer', fn ($dq) => $dq->where('name', 'like', $like)->orWhere('email', 'like', $like))
                    ->orWhereHas('project', fn ($pq) => $pq->where('title', 'like', $like));
            });
        }

        if ($status = $request->query('status')) {
            if (in_array($status, ['open', 'pending', 'resolved'], true)) {
                $query->where('support_status', $status);
            }
        }

        if ($priority = $request->query('priority')) {
            if (in_array($priority, ['normal', 'high', 'urgent'], true)) {
                $query->where('priority', $priority);
            }
        }

        if ($request->query('unread') === '1') {
            $query->whereHas('messages', fn ($mq) => $mq->whereNull('read_at'));
        }

        $totalConversations = Conversation::count();
        $unreadConversations = Conversation::whereHas('messages', fn ($mq) => $mq->whereNull('read_at'))->count();
        $openConversations = Conversation::where('support_status', 'open')->count();
        $resolvedConversations = Conversation::where('support_status', 'resolved')->count();

        $conversations = $query->paginate(20)->withQueryString();

        return view('admin.messages.index', compact(
            'conversations',
            'totalConversations',
            'unreadConversations',
            'openConversations',
            'resolvedConversations'
        ));
    }

    public function show(Conversation $conversation): View
    {
        $conversation->load([
            'buyer:id,name,email,role',
            'developer:id,name,email,role',
            'project:id,title,slug,status',
            'messages' => fn ($q) => $q->with('sender:id,name,role')->oldest(),
        ]);

        return view('admin.messages.show', compact('conversation'));
    }

    public function updateStatus(Request $request, Conversation $conversation): RedirectResponse
    {
        $validated = $request->validate([
            'support_status' => ['nullable', 'in:open,pending,resolved'],
            'priority' => ['nullable', 'in:normal,high,urgent'],
        ]);

        $updates = [];
        if (isset($validated['support_status'])) {
            $updates['support_status'] = $validated['support_status'];
        }
        if (isset($validated['priority'])) {
            $updates['priority'] = $validated['priority'];
        }

        if (!empty($updates)) {
            $conversation->update($updates);
        }

        return back()->with('success', 'Conversation updated.');
    }
}

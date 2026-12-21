<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Project;
use App\Models\Registration;
use App\Notifications\DeveloperNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MessageController extends Controller
{
    /**
     * Get the authenticated user from the 'test' guard.
     */
    protected function getAuthenticatedUser(): ?Registration
    {
        return Auth::guard('test')->user();
    }

    /**
     * Display the conversations inbox for the authenticated user.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $this->getAuthenticatedUser();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your messages.');
        }

        $conversations = Conversation::with(['buyer', 'developer', 'project', 'latestMessage'])
            ->where(function ($query) use ($user) {
                $query->where('buyer_id', $user->id)
                    ->orWhere('developer_id', $user->id);
            })
            ->orderByDesc('last_message_at')
            ->paginate(15);

        $unreadCount = Message::where('recipient_id', $user->id)
            ->whereNull('read_at')
            ->count();

        return view('messages.index', compact('conversations', 'user', 'unreadCount'));
    }

    /**
     * Display a single conversation and its messages.
     */
    public function sync(Request $request, int|string $id): JsonResponse
    {
        $user = $this->getAuthenticatedUser();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        $conversation = Conversation::findOrFail($id);
        if (!$conversation->hasParticipant($user->id)) {
            return response()->json(['success' => false], 403);
        }

        // Mark incoming unread messages as read when viewer is actively syncing
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $afterId = (int) $request->query('after_id', 0);

        $newMessages = $conversation->messages()
            ->where('id', '>', $afterId)
            ->with('sender:id,name,image')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn ($m) => [
                'id'           => $m->id,
                'sender_id'    => $m->sender_id,
                'sender_name'  => $m->sender->name ?? 'User',
                'sender_image' => $m->sender->image ?? null,
                'body'         => $m->body,
                'created_at'   => $m->created_at?->toIso8601String(),
                'read_at'      => $m->read_at?->toIso8601String(),
            ]);

        $readIds = $conversation->messages()
            ->where('sender_id', $user->id)
            ->whereNotNull('read_at')
            ->pluck('id');

        return response()->json([
            'success'      => true,
            'read_ids'     => $readIds,
            'new_messages' => $newMessages,
        ]);
    }

    public function show(Request $request, int|string $id): View|RedirectResponse
    {
        $user = $this->getAuthenticatedUser();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your messages.');
        }

        $conversation = Conversation::with(['buyer', 'developer', 'project'])->findOrFail($id);

        if (!$conversation->isParticipant($user->id)) {
            abort(403, 'You do not have permission to view this conversation.');
        }

        // Mark unread messages in this conversation received by this user as read
        Message::where('conversation_id', $conversation->id)
            ->where('recipient_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        // Paginate / fetch messages chronologically
        $messages = $conversation->messages()
            ->with(['sender'])
            ->orderBy('created_at', 'asc')
            ->paginate(50);

        // All user conversations for the sidebar inbox
        $allConversations = Conversation::with(['buyer', 'developer', 'project', 'latestMessage'])
            ->where(function ($query) use ($user) {
                $query->where('buyer_id', $user->id)
                    ->orWhere('developer_id', $user->id);
            })
            ->orderByDesc('last_message_at')
            ->get();

        $unreadCount = Message::where('recipient_id', $user->id)
            ->whereNull('read_at')
            ->count();

        $otherUser = $conversation->getOtherParticipant($user->id);

        return view('messages.show', compact('conversation', 'messages', 'allConversations', 'user', 'otherUser', 'unreadCount'));
    }

    /**
     * Reply to an existing conversation.
     */
    public function reply(Request $request, int|string $id): RedirectResponse|JsonResponse
    {
        $user = $this->getAuthenticatedUser();
        if (!$user) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            return redirect()->route('login')->with('error', 'Please login to send messages.');
        }

        $conversation = Conversation::findOrFail($id);

        if (!$conversation->isParticipant($user->id)) {
            abort(403, 'You do not have permission to reply in this conversation.');
        }

        $validated = $request->validate([
            'body' => 'required|string|min:1|max:5000',
        ]);

        $recipientId = ((int) $conversation->buyer_id === (int) $user->id)
            ? $conversation->developer_id
            : $conversation->buyer_id;

        if ((int) $recipientId === (int) $user->id) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'You cannot send a message to yourself.'], 422);
            }
            return back()->with('error', 'You cannot send a message to yourself.');
        }

        $createdMessage = null;

        DB::transaction(function () use ($conversation, $user, $recipientId, $validated, &$createdMessage) {
            $createdMessage = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $user->id,
                'recipient_id' => $recipientId,
                'body' => trim($validated['body']),
            ]);

            $conversation->update([
                'last_message_at' => now(),
            ]);

            // Notify the recipient about the new message (both developers and buyers)
            $recipient = Registration::find($recipientId);
            if ($recipient && (int) $recipient->id !== (int) $user->id) {
                $recipient->notify(new DeveloperNotification([
                    'type' => 'new_message',
                    'title' => 'New Message from ' . $user->name,
                    'message' => Str::limit($createdMessage->body, 120),
                    'sender_id' => $user->id,
                    'sender_name' => $user->name,
                    'conversation_id' => $conversation->id,
                    'message_id' => $createdMessage->id,
                    'related_id' => $conversation->id,
                    'url' => route('messages.show', $conversation->id),
                    'meta' => [
                        'conversation_id' => $conversation->id,
                        'message_id' => $createdMessage->id,
                        'sender_id' => $user->id,
                        'sender_name' => $user->name,
                    ],
                    'created_at' => now()->toIso8601String(),
                ]));
            }
        });

        // Broadcast event only after database transaction successfully commits
        if ($createdMessage) {
            broadcast(new MessageSent($createdMessage))->toOthers();
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully.',
                'data' => [
                    'id' => $createdMessage->id,
                    'body' => $createdMessage->body,
                    'created_at' => $createdMessage->created_at->format('M d, Y h:i A'),
                    'sender_name' => $user->name,
                ]
            ]);
        }

        return redirect()->route('messages.show', $conversation->id)->with('success', 'Message sent successfully.');
    }

    /**
     * Start a new conversation (typically initiated by a buyer to a developer).
     */
    public function start(Request $request): RedirectResponse|JsonResponse
    {
        $user = $this->getAuthenticatedUser();
        if (!$user) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            return redirect()->route('login')->with('error', 'Please login to contact the developer.');
        }

        $validated = $request->validate([
            'developer_id' => 'required|integer|exists:registrations,id',
            'project_id' => 'nullable|integer|exists:projects,id',
            'body' => 'required|string|min:1|max:5000',
        ]);

        $developerId = (int) $validated['developer_id'];

        if ((int) $user->id === $developerId) {
            $msg = 'You cannot initiate a conversation with yourself.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $developer = Registration::findOrFail($developerId);
        if ($developer->role !== 'developer') {
            $msg = 'Messages can only be initiated with developer accounts.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $projectId = !empty($validated['project_id']) ? (int) $validated['project_id'] : null;

        if ($projectId) {
            $project = Project::find($projectId);
            if (!$project || (int) $project->developer_id !== $developerId) {
                $msg = 'The specified project does not belong to this developer.';
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }
        }

        $conversation = null;
        $createdMessage = null;

        DB::transaction(function () use ($user, $developer, $projectId, $validated, &$conversation, &$createdMessage) {
            // Prevent duplicate conversations for the same buyer, developer, and project
            $query = Conversation::where('buyer_id', $user->id)
                ->where('developer_id', $developer->id);

            if ($projectId) {
                $query->where('project_id', $projectId);
            } else {
                $query->whereNull('project_id');
            }

            $conversation = $query->first();

            if (!$conversation) {
                $conversation = Conversation::create([
                    'buyer_id' => $user->id,
                    'developer_id' => $developer->id,
                    'project_id' => $projectId,
                    'last_message_at' => now(),
                ]);
            } else {
                $conversation->update([
                    'last_message_at' => now(),
                ]);
            }

            // Create message
            $createdMessage = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $user->id,
                'recipient_id' => $developer->id,
                'body' => trim($validated['body']),
            ]);

            // Notify developer
            $developer->notify(new DeveloperNotification([
                'type' => 'new_message',
                'title' => 'New Message from ' . $user->name,
                'message' => Str::limit($createdMessage->body, 120),
                'sender_id' => $user->id,
                'sender_name' => $user->name,
                'conversation_id' => $conversation->id,
                'message_id' => $createdMessage->id,
                'related_id' => $conversation->id,
                'url' => route('messages.show', $conversation->id),
                'meta' => [
                    'conversation_id' => $conversation->id,
                    'message_id' => $createdMessage->id,
                    'sender_id' => $user->id,
                    'sender_name' => $user->name,
                ],
                'created_at' => now()->toIso8601String(),
            ]));
        });

        // Broadcast event only after database transaction successfully commits
        if ($createdMessage) {
            broadcast(new MessageSent($createdMessage))->toOthers();
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Conversation started successfully.',
                'conversation_id' => $conversation->id,
                'redirect_url' => route('messages.show', $conversation->id),
            ]);
        }

        return redirect()->route('messages.show', $conversation->id)->with('success', 'Conversation started successfully.');
    }
}


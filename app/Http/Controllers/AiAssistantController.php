<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Services\AI\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AiAssistantController extends Controller
{
    public function __construct(protected GeminiService $gemini) {}

    /**
     * Resolve current actor identity without trusting client input.
     *
     * @return array{user_id: ?int, guard: string, role: string, session_id: string}
     */
    protected function resolveActor(Request $request): array
    {
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            return [
                'user_id' => $admin->id,
                'guard' => 'admin',
                'role' => 'admin',
                'session_id' => $request->session()->getId(),
            ];
        }

        if (Auth::guard('test')->check()) {
            $user = Auth::guard('test')->user();
            $role = in_array($user->role, ['buyer', 'developer'], true) ? $user->role : 'buyer';
            return [
                'user_id' => $user->id,
                'guard' => 'test',
                'role' => $role,
                'session_id' => $request->session()->getId(),
            ];
        }

        if (!$request->session()->has('ai_guest_id')) {
            $request->session()->put('ai_guest_id', Str::uuid()->toString());
        }

        return [
            'user_id' => null,
            'guard' => 'guest',
            'role' => 'guest',
            'session_id' => (string) $request->session()->get('ai_guest_id'),
        ];
    }

    public function index(Request $request): JsonResponse
    {
        $actor = $this->resolveActor($request);

        $query = ChatConversation::query()
            ->where('user_guard', $actor['guard'])
            ->latest('last_message_at')
            ->latest('id');

        if ($actor['guard'] === 'guest') {
            $query->whereNull('user_id')->where('guest_session_id', $actor['session_id']);
        } else {
            $query->where('user_id', $actor['user_id']);
        }

        $conversations = $query->limit(20)->get(['id', 'title', 'last_message_at', 'created_at']);

        return response()->json([
            'success' => true,
            'role' => $actor['role'],
            'conversations' => $conversations,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $this->resolveActor($request);

        $conversation = ChatConversation::create([
            'user_id' => $actor['user_id'],
            'user_guard' => $actor['guard'],
            'user_role' => $actor['role'],
            'guest_session_id' => $actor['guard'] === 'guest' ? $actor['session_id'] : null,
            'title' => 'New AI Chat',
            'status' => 'active',
            'last_message_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'conversation' => $conversation->only(['id', 'title', 'last_message_at', 'created_at']),
        ], 201);
    }

    public function show(Request $request, ChatConversation $conversation): JsonResponse
    {
        $actor = $this->resolveActor($request);
        if (!$conversation->isOwnedBy($actor['user_id'], $actor['guard'], $actor['session_id'])) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $messages = $conversation->messages()
            ->orderBy('id', 'asc')
            ->limit(50)
            ->get(['id', 'sender_type', 'message', 'metadata', 'created_at']);

        return response()->json([
            'success' => true,
            'conversation' => $conversation->only(['id', 'title', 'last_message_at']),
            'messages' => $messages,
        ]);
    }

    public function sendMessage(Request $request, ChatConversation $conversation): JsonResponse
    {
        $actor = $this->resolveActor($request);
        if (!$conversation->isOwnedBy($actor['user_id'], $actor['guard'], $actor['session_id'])) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:1000'],
            'page_context' => ['nullable', 'array'],
            'page_context.path' => ['nullable', 'string', 'max:200'],
            'page_context.project_slug' => ['nullable', 'string', 'max:200'],
        ]);

        $pageContext = [];
        if (!empty($validated['page_context']['path'])) {
            $pageContext['path'] = Str::limit((string) $validated['page_context']['path'], 200, '');
        }
        if (!empty($validated['page_context']['project_slug'])) {
            $slug = (string) $validated['page_context']['project_slug'];
            $approvedProject = \App\Models\Project::where('slug', $slug)
                ->where('status', 'approved')
                ->first(['id', 'title', 'slug']);
            if ($approvedProject) {
                $pageContext['current_project'] = [
                    'id' => $approvedProject->id,
                    'title' => $approvedProject->title,
                    'slug' => $approvedProject->slug,
                ];
            }
        }

        // Configurable daily usage limit per user/session
        $dailyLimit = (int) config('services.gemini.daily_limit', 50);
        $actorKey = $actor['guard'] === 'guest'
            ? 'ai_daily_guest_' . sha1($actor['session_id'])
            : "ai_daily_{$actor['guard']}_{$actor['user_id']}";
        $dailyKey = $actorKey . '_' . now()->format('Y-m-d');
        $usedToday = (int) Cache::get($dailyKey, 0);

        if ($dailyLimit > 0 && $usedToday >= $dailyLimit) {
            return response()->json([
                'success' => false,
                'message' => 'Daily AI assistant message limit reached. Please try again tomorrow.',
            ], 429);
        }

        Cache::put($dailyKey, $usedToday + 1, now()->endOfDay());

        $userText = trim($validated['message']);
        $maxContext = (int) config('services.gemini.max_context_messages', 12);

        $history = $conversation->messages()
            ->orderByDesc('id')
            ->limit($maxContext)
            ->get(['sender_type', 'message'])
            ->reverse()
            ->values()
            ->toArray();

        $userMsg = ChatMessage::create([
            'chat_conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'message' => $userText,
        ]);

        if ($conversation->title === 'New AI Chat') {
            $conversation->title = Str::limit($userText, 50);
        }

        $aiResult = $this->gemini->chat(
            $history,
            $userText,
            $actor['user_id'],
            $actor['guard'],
            $actor['role'],
            $pageContext
        );

        $assistantMsg = ChatMessage::create([
            'chat_conversation_id' => $conversation->id,
            'sender_type' => 'assistant',
            'message' => $aiResult['reply'],
            'metadata' => !empty($aiResult['projects']) ? ['projects' => array_values($aiResult['projects'])] : null,
        ]);

        $conversation->last_message_at = now();
        $conversation->save();

        return response()->json([
            'success' => true,
            'conversation' => $conversation->only(['id', 'title', 'last_message_at']),
            'user_message' => $userMsg->only(['id', 'sender_type', 'message', 'created_at']),
            'assistant_message' => $assistantMsg->only(['id', 'sender_type', 'message', 'metadata', 'created_at']),
        ]);
    }

    public function destroy(Request $request, ChatConversation $conversation): JsonResponse
    {
        $actor = $this->resolveActor($request);
        if (!$conversation->isOwnedBy($actor['user_id'], $actor['guard'], $actor['session_id'])) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $conversation->delete();

        return response()->json(['success' => true]);
    }
}

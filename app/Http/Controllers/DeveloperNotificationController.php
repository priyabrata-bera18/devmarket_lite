<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeveloperNotificationController extends Controller
{
    /**
     * Get the authenticated developer instance or return null.
     */
    protected function getAuthenticatedDeveloper()
    {
        $developer = Auth::guard('test')->user();
        if (!$developer || $developer->role !== 'developer') {
            return null;
        }
        return $developer;
    }

    /**
     * Display the full Notification Center page for the authenticated developer.
     */
    public function index(Request $request)
    {
        $developer = $this->getAuthenticatedDeveloper();
        if (!$developer) {
            return redirect()->route('login')->with('error', 'Please login to access notifications.');
        }

        $filter = $request->query('filter', 'all');

        $query = $developer->notifications()->latest();

        // Calculate counts for each category filter tab
        $allCount = $developer->notifications()->count();
        $unreadCount = $developer->unreadNotifications()->count();
        $projectsCount = $developer->notifications()->where('data->type', 'like', 'project_%')->count();
        $categoriesCount = $developer->notifications()->where('data->type', 'like', 'category_%')->count();
        $messagesCount = $developer->notifications()->where(function ($q) {
            $q->where('data->type', 'new_message')->orWhere('data->type', 'like', '%message%');
        })->count();
        $accountCount = $developer->notifications()->where(function ($q) {
            $q->where('data->type', 'like', 'account_%')->orWhere('data->type', 'general');
        })->count();

        // Apply tab filter to current paginated results
        if ($filter === 'unread') {
            $query->whereNull('read_at');
        } elseif ($filter === 'projects') {
            $query->where('data->type', 'like', 'project_%');
        } elseif ($filter === 'categories') {
            $query->where('data->type', 'like', 'category_%');
        } elseif ($filter === 'messages') {
            $query->where(function ($q) {
                $q->where('data->type', 'new_message')->orWhere('data->type', 'like', '%message%');
            });
        } elseif ($filter === 'account') {
            $query->where(function ($q) {
                $q->where('data->type', 'like', 'account_%')->orWhere('data->type', 'general');
            });
        }

        $notifications = $query->paginate(15)->appends($request->query());

        return view('developer.notifications.index', compact(
            'developer',
            'notifications',
            'filter',
            'allCount',
            'unreadCount',
            'projectsCount',
            'categoriesCount',
            'messagesCount',
            'accountCount'
        ));
    }

    /**
     * Mark a single notification as read (via AJAX).
     */
    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $developer = $this->getAuthenticatedDeveloper();
        if (!$developer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Developer session required.'
            ], 401);
        }

        // Strictly search only within authenticated developer's notifications
        $notification = $developer->notifications()->where('id', $id)->first();
        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found or access denied.'
            ], 404);
        }

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $unreadCount = $developer->unreadNotifications()->count();
        $totalCount = $developer->notifications()->count();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
            'unread_count' => $unreadCount,
            'total_count' => $totalCount,
            'notification_id' => $id,
        ], 200);
    }

    /**
     * Mark all unread notifications as read for the authenticated developer (via AJAX).
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $developer = $this->getAuthenticatedDeveloper();
        if (!$developer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Developer session required.'
            ], 401);
        }

        $developer->unreadNotifications()->update(['read_at' => now()]);
        $totalCount = $developer->notifications()->count();

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.',
            'unread_count' => 0,
            'total_count' => $totalCount,
        ], 200);
    }

    /**
     * Delete a single notification (via AJAX).
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        $developer = $this->getAuthenticatedDeveloper();
        if (!$developer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Developer session required.'
            ], 401);
        }

        // Strictly search only within authenticated developer's notifications
        $notification = $developer->notifications()->where('id', $id)->first();
        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found or access denied.'
            ], 404);
        }

        $notification->delete();

        $unreadCount = $developer->unreadNotifications()->count();
        $totalCount = $developer->notifications()->count();

        return response()->json([
            'success' => true,
            'message' => 'Notification removed.',
            'unread_count' => $unreadCount,
            'total_count' => $totalCount,
            'notification_id' => $id,
        ], 200);
    }

    /**
     * Handle notification link clicks:
     * Marks the notification as read, then safely redirects to the validated destination.
     */
    public function click(Request $request, string $id): RedirectResponse
    {
        $developer = $this->getAuthenticatedDeveloper();
        if (!$developer) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $notification = $developer->notifications()->where('id', $id)->first();
        if (!$notification) {
            return redirect()->route('developer.dashboard')->with('error', 'Notification not found.');
        }

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $data = $notification->data;
        $type = $data['type'] ?? 'general';
        $projectId = $data['project_id'] ?? $data['related_id'] ?? null;
        $categoryId = $data['category_id'] ?? $data['related_id'] ?? null;
        $targetUrl = $data['url'] ?? null;

        // Handle project notifications gracefully if project was deleted
        if (str_starts_with($type, 'project_')) {
            if (!empty($projectId)) {
                $projectExists = \App\Models\Project::where('id', $projectId)->exists();
                if (!$projectExists) {
                    return redirect()->route('developer.projects.index')
                        ->with('info', 'The project referenced in this notification is no longer available.');
                }
            }

            if ($type === 'project_rejected' && !empty($projectId)) {
                $targetUrl = route('projects.edit', $projectId);
            } elseif ($type === 'project_approved') {
                $targetUrl = route('developer.projects.index');
            }
        }

        // Category notifications always open Developer Category Suggestions page
        if (str_starts_with($type, 'category_')) {
            $targetUrl = route('developer.categories.suggest');
        }

        // New Message notifications: verify conversation and participation
        if ($type === 'new_message') {
            $conversationId = $data['conversation_id'] ?? ($data['meta']['conversation_id'] ?? ($data['related_id'] ?? null));
            if (!empty($conversationId)) {
                $conversation = \App\Models\Conversation::find($conversationId);
                if ($conversation && $conversation->isParticipant($developer->id)) {
                    return redirect()->route('messages.show', $conversation->id);
                }
            }
            return redirect()->route('messages.index')
                ->with('info', 'The conversation referenced in this notification is no longer available.');
        }

        // Prevent open redirect vulnerabilities:
        // Must start with '/' or match application root URL
        $appUrl = url('/');
        $isSafe = false;

        if (!empty($targetUrl) && is_string($targetUrl)) {
            $parsedTarget = parse_url($targetUrl);
            $parsedApp = parse_url($appUrl);

            // Relative path like '/developer/projects'
            if (str_starts_with($targetUrl, '/') && !str_starts_with($targetUrl, '//')) {
                $isSafe = true;
            }
            // Absolute URL matching the app host
            elseif (isset($parsedTarget['host']) && isset($parsedApp['host']) && $parsedTarget['host'] === $parsedApp['host']) {
                $isSafe = true;
            }
        }

        if (!$isSafe) {
            $targetUrl = route('developer.dashboard');
        }

        return redirect()->to($targetUrl);
    }
}


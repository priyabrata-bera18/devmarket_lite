<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BuyerNotificationController extends Controller
{
    /**
     * Get the authenticated buyer instance or return null.
     */
    protected function getAuthenticatedBuyer(): ?Registration
    {
        $user = Auth::guard('test')->user();
        if (!$user || $user->role !== 'buyer') {
            return null;
        }
        return $user;
    }

    /**
     * Display the Notification Center page for the authenticated buyer.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $buyer = $this->getAuthenticatedBuyer();
        if (!$buyer) {
            return redirect()->route('login')->with('error', 'Please login to view your notifications.');
        }

        $filter = $request->query('filter', 'all');

        $query = $buyer->notifications()->latest();

        // Calculate counts for buyer notification filter tabs
        $allCount = $buyer->notifications()->count();
        $unreadCount = $buyer->unreadNotifications()->count();
        $messagesCount = $buyer->notifications()->where(function ($q) {
            $q->where('data->type', 'new_message')->orWhere('data->type', 'like', '%message%');
        })->count();
        $ordersCount = $buyer->notifications()->where(function ($q) {
            $q->where('data->type', 'like', 'order_%')->orWhere('data->type', 'like', '%order%');
        })->count();
        $systemCount = $buyer->notifications()->where(function ($q) {
            $q->where('data->type', 'like', 'account_%')->orWhere('data->type', 'general');
        })->count();

        // Apply tab filter
        if ($filter === 'unread') {
            $query->whereNull('read_at');
        } elseif ($filter === 'messages') {
            $query->where(function ($q) {
                $q->where('data->type', 'new_message')->orWhere('data->type', 'like', '%message%');
            });
        } elseif ($filter === 'orders') {
            $query->where(function ($q) {
                $q->where('data->type', 'like', 'order_%')->orWhere('data->type', 'like', '%order%');
            });
        } elseif ($filter === 'system') {
            $query->where(function ($q) {
                $q->where('data->type', 'like', 'account_%')->orWhere('data->type', 'general');
            });
        }

        $notifications = $query->paginate(15)->appends($request->query());

        return view('user.notifications.index', compact(
            'buyer',
            'notifications',
            'filter',
            'allCount',
            'unreadCount',
            'messagesCount',
            'ordersCount',
            'systemCount'
        ));
    }

    /**
     * Mark a single notification as read (via AJAX).
     */
    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $buyer = $this->getAuthenticatedBuyer();
        if (!$buyer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Buyer session required.'
            ], 401);
        }

        // Strictly search only within authenticated buyer's notifications
        $notification = $buyer->notifications()->where('id', $id)->first();
        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found or access denied.'
            ], 404);
        }

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $unreadCount = $buyer->unreadNotifications()->count();
        $totalCount = $buyer->notifications()->count();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
            'unread_count' => $unreadCount,
            'total_count' => $totalCount,
            'notification_id' => $id,
        ], 200);
    }

    /**
     * Mark all unread notifications as read for the authenticated buyer (via AJAX).
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $buyer = $this->getAuthenticatedBuyer();
        if (!$buyer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Buyer session required.'
            ], 401);
        }

        $buyer->unreadNotifications()->update(['read_at' => now()]);
        $totalCount = $buyer->notifications()->count();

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
        $buyer = $this->getAuthenticatedBuyer();
        if (!$buyer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Buyer session required.'
            ], 401);
        }

        // Strictly search only within authenticated buyer's notifications
        $notification = $buyer->notifications()->where('id', $id)->first();
        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found or access denied.'
            ], 404);
        }

        $notification->delete();

        $unreadCount = $buyer->unreadNotifications()->count();
        $totalCount = $buyer->notifications()->count();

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
        $buyer = $this->getAuthenticatedBuyer();
        if (!$buyer) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $notification = $buyer->notifications()->where('id', $id)->first();
        if (!$notification) {
            return redirect()->route('home.index')->with('error', 'Notification not found.');
        }

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $data = $notification->data;
        $type = $data['type'] ?? 'general';
        $targetUrl = $data['url'] ?? null;

        // New Message notifications: verify conversation and participation
        if ($type === 'new_message') {
            $conversationId = $data['conversation_id'] ?? ($data['meta']['conversation_id'] ?? ($data['related_id'] ?? null));
            if (!empty($conversationId)) {
                $conversation = \App\Models\Conversation::find($conversationId);
                if ($conversation && $conversation->isParticipant($buyer->id)) {
                    return redirect()->route('messages.show', $conversation->id);
                }
            }
            return redirect()->route('messages.index')
                ->with('info', 'The conversation referenced in this notification is no longer available.');
        }

        // Validate destination to prevent open redirect vulnerabilities
        $appUrl = url('/');
        $isSafe = false;

        if (!empty($targetUrl) && is_string($targetUrl)) {
            $parsedTarget = parse_url($targetUrl);
            $parsedApp = parse_url($appUrl);

            // Relative path like '/messages'
            if (str_starts_with($targetUrl, '/') && !str_starts_with($targetUrl, '//')) {
                $isSafe = true;
            }
            // Absolute URL matching the app host
            elseif (isset($parsedTarget['host']) && isset($parsedApp['host']) && $parsedTarget['host'] === $parsedApp['host']) {
                $isSafe = true;
            }
        }

        if (!$isSafe) {
            $targetUrl = route('buyer.notifications.index');
        }

        return redirect()->to($targetUrl);
    }
}


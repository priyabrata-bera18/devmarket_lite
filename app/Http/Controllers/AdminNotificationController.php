<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminNotificationController extends Controller
{
    /**
     * Mark a single notification as read (via AJAX).
     */
    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $notification = $admin->notifications()->where('id', $id)->first();
        if (!$notification) {
            return response()->json(['success' => false, 'message' => 'Notification not found.'], 404);
        }

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $unreadCount = $admin->unreadNotifications()->count();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
            'unread_count' => $unreadCount,
            'notification_id' => $id,
        ]);
    }

    /**
     * Mark all unread notifications as read (via AJAX).
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $admin->unreadNotifications()->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.',
            'unread_count' => 0,
        ]);
    }

    /**
     * Delete a single notification (via AJAX).
     * Strictly deletes only the notification record, never the related category.
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $notification = $admin->notifications()->where('id', $id)->first();
        if (!$notification) {
            return response()->json(['success' => false, 'message' => 'Notification not found.'], 404);
        }

        $notification->delete();

        $unreadCount = $admin->unreadNotifications()->count();
        $totalCount = $admin->notifications()->count();

        return response()->json([
            'success' => true,
            'message' => 'Notification removed.',
            'unread_count' => $unreadCount,
            'total_count' => $totalCount,
            'notification_id' => $id,
        ]);
    }

    /**
     * Handle notification link clicks:
     * Marks the notification as read, then safely redirects to the target admin page.
     */
    public function click(Request $request, string $id): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('admin.login');
        }

        $notification = $admin->notifications()->where('id', $id)->first();
        if ($notification && is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $targetUrl = route('admin.categories.index');
        if ($notification && isset($notification->data['url'])) {
            $storedUrl = (string) $notification->data['url'];
            // Validate internal application URL for safety
            $appHost = parse_url(config('app.url'), PHP_URL_HOST);
            $parsedHost = parse_url($storedUrl, PHP_URL_HOST);

            if (empty($parsedHost) || $parsedHost === $appHost || $parsedHost === 'localhost' || $parsedHost === '127.0.0.1') {
                $targetUrl = $storedUrl;
            }
        }

        return redirect()->to($targetUrl);
    }
}


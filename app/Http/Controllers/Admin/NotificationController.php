<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Registration;
use App\Notifications\DeveloperNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $total = DatabaseNotification::count();
        $read = DatabaseNotification::whereNotNull('read_at')->count();
        $unread = DatabaseNotification::whereNull('read_at')->count();
        $notifications = DatabaseNotification::latest()->paginate(20, ['*'], 'notif_page');
        $users = Registration::orderBy('name')->limit(100)->get(['id', 'name', 'email', 'role']);

        $annQuery = Announcement::with('creator:id,name')->latest();
        if ($search = trim((string) $request->query('search', ''))) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
            $annQuery->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('message', 'like', $like));
        }
        if ($status = $request->query('status')) {
            $annQuery->where('status', $status);
        }
        $announcements = $annQuery->paginate(15, ['*'], 'ann_page')->withQueryString();

        return view('admin.notifications.index', compact(
            'total',
            'read',
            'unread',
            'notifications',
            'users',
            'announcements'
        ));
    }

    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'message' => ['required', 'string', 'max:1000'],
            'type' => ['required', 'in:general_announcement,project_update,maintenance_notice,security_notice,marketplace_announcement'],
            'audience' => ['required', 'in:everyone,buyers,developers,user'],
            'display_location' => ['nullable', 'in:banner,bell,both'],
            'priority' => ['nullable', 'in:normal,important,urgent'],
            'status' => ['nullable', 'in:draft,scheduled,published'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_dismissible' => ['nullable', 'boolean'],
            'user_id' => ['nullable', 'integer', 'exists:registrations,id'],
            'url' => ['nullable', 'string', 'max:255'],
        ]);

        $safeUrl = $this->sanitizeInternalUrl($validated['url'] ?? null);
        $displayLocation = $validated['display_location'] ?? 'bell';
        $priority = $validated['priority'] ?? 'normal';
        $status = $validated['status'] ?? 'published';
        $isDismissible = $request->boolean('is_dismissible', true);

        $announcement = Announcement::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'audience' => $validated['audience'],
            'target_user_id' => $validated['audience'] === 'user' ? ($validated['user_id'] ?? null) : null,
            'display_location' => $displayLocation,
            'priority' => $priority,
            'action_url' => $safeUrl,
            'starts_at' => $validated['starts_at'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_dismissible' => $isDismissible,
            'status' => $status,
            'created_by' => Auth::guard('admin')->id(),
        ]);

        $sentCount = 0;
        if ($status === 'published' && in_array($displayLocation, ['bell', 'both'], true)) {
            $sentCount = $this->deliverToBell($announcement);
        }

        Announcement::flushBannerCache();

        return back()->with('success', $sentCount > 0
            ? "Announcement saved and sent to {$sentCount} recipient(s)."
            : 'Announcement saved successfully.');
    }

    public function publish(Announcement $announcement): RedirectResponse
    {
        $announcement->update(['status' => 'published']);
        Announcement::flushBannerCache();

        return back()->with('success', 'Announcement published.');
    }

    public function unpublish(Announcement $announcement): RedirectResponse
    {
        $announcement->update(['status' => 'draft']);
        Announcement::flushBannerCache();

        return back()->with('success', 'Announcement unpublished.');
    }

    public function destroyAnnouncement(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();
        Announcement::flushBannerCache();

        return back()->with('success', 'Announcement deleted.');
    }

    public function destroy(string $id): RedirectResponse
    {
        DatabaseNotification::where('id', $id)->delete();

        return back()->with('success', 'Notification deleted.');
    }

    private function deliverToBell(Announcement $announcement): int
    {
        $recipients = match ($announcement->audience) {
            'everyone' => Registration::get(['id']),
            'buyers' => Registration::where('role', 'buyer')->get(['id']),
            'developers' => Registration::where('role', 'developer')->get(['id']),
            'user' => $announcement->target_user_id
                ? Registration::where('id', $announcement->target_user_id)->get(['id'])
                : collect(),
            default => collect(),
        };

        if ($recipients->isEmpty()) {
            return 0;
        }

        $now = now();
        $payload = json_encode([
            'type' => $announcement->type,
            'title' => $announcement->title,
            'message' => $announcement->message,
            'url' => $announcement->action_url,
            'announcement_id' => $announcement->id,
        ]);

        $rows = $recipients->map(fn ($u) => [
            'id' => (string) Str::uuid(),
            'type' => DeveloperNotification::class,
            'notifiable_type' => Registration::class,
            'notifiable_id' => $u->id,
            'data' => $payload,
            'read_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        DB::transaction(fn () => DB::table('notifications')->insert($rows));

        return count($rows);
    }

    private function sanitizeInternalUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }
        $trimmed = trim($url);
        if (str_starts_with($trimmed, '/') && !str_starts_with($trimmed, '//')) {
            return $trimmed;
        }
        return null;
    }
}

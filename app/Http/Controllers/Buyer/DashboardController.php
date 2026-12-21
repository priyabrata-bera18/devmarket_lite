<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the authenticated Buyer Dashboard.
     */
    public function index()
    {
        $buyer = Auth::guard('test')->user();

        if (!$buyer || $buyer->role !== 'buyer') {
            return redirect()->route('login');
        }

        // Conversations & Unread Messages (strictly scoped to this buyer)
        $recentConversations = Conversation::where('buyer_id', $buyer->id)
            ->with(['developer', 'latestMessage'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        $totalConversationsCount = Conversation::where('buyer_id', $buyer->id)->count();

        $unreadMessagesCount = Message::whereHas('conversation', function ($q) use ($buyer) {
            $q->where('buyer_id', $buyer->id);
        })
            ->where('sender_id', '!=', $buyer->id)
            ->whereNull('read_at')
            ->count();

        // Notifications (strictly scoped to this buyer)
        $unreadNotificationsCount = $buyer->unreadNotifications()->count();
        $recentNotifications = $buyer->notifications()->latest()->take(5)->get();

        // Real Purchased Projects & Orders statistics
        $purchasedProjectsCount = \App\Models\OrderItem::whereHas('order', function ($q) use ($buyer) {
            $q->where('buyer_id', $buyer->id)->where('status', \App\Models\Order::STATUS_PAID);
        })->distinct('project_id')->count('project_id');

        $activeOrdersCount = \App\Models\Order::where('buyer_id', $buyer->id)
            ->whereIn('status', [\App\Models\Order::STATUS_PENDING, \App\Models\Order::STATUS_PAID])
            ->count();

        $purchasedItems = \App\Models\OrderItem::whereHas('order', function ($q) use ($buyer) {
            $q->where('buyer_id', $buyer->id)->where('status', \App\Models\Order::STATUS_PAID);
        })
            ->with([
                'order',
                'project.category',
                'project.technologies',
                'project.images',
                'project.documentation',
                'project.documentationFiles',
                'developer',
            ])
            ->latest()
            ->paginate(6);

        return view('buyer.dashboard', compact(
            'buyer',
            'recentConversations',
            'totalConversationsCount',
            'unreadMessagesCount',
            'unreadNotificationsCount',
            'recentNotifications',
            'purchasedProjectsCount',
            'activeOrdersCount',
            'purchasedItems'
        ));
    }
}

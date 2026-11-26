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

        // Orders, Purchased Projects, and Wishlist systems are not yet implemented in DB
        $hasOrdersSystem = false;
        $hasWishlistSystem = false;

        return view('buyer.dashboard', compact(
            'buyer',
            'recentConversations',
            'totalConversationsCount',
            'unreadMessagesCount',
            'unreadNotificationsCount',
            'recentNotifications',
            'hasOrdersSystem',
            'hasWishlistSystem'
        ));
    }
}

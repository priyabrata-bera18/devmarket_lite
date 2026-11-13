<?php

use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {
    $conversation = Conversation::find($conversationId);
    if (!$conversation) {
        return false;
    }
    return $conversation->isParticipant((int) $user->id);
});

Broadcast::channel('online', function ($user) {
    if (!$user) {
        return false;
    }

    // Minimum necessary public information only - never expose email, phone, password
    return [
        'id' => (int) $user->id,
        'name' => $user->name,
        'role' => $user->role,
        'image' => !empty($user->image) ? asset('uploads/' . $user->image) : null,
    ];
});

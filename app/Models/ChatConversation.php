<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatConversation extends Model
{
    protected $fillable = [
        'user_id',
        'user_guard',
        'user_role',
        'guest_session_id',
        'title',
        'status',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'chat_conversation_id');
    }

    public function isOwnedBy(?int $userId, string $guard, ?string $sessionId): bool
    {
        if ($guard === 'guest') {
            return $this->user_guard === 'guest'
                && $this->user_id === null
                && !empty($sessionId)
                && hash_equals((string) $this->guest_session_id, (string) $sessionId);
        }

        return $this->user_guard === $guard
            && $userId !== null
            && (int) $this->user_id === (int) $userId;
    }
}

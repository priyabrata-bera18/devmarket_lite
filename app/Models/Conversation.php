<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_id',
        'developer_id',
        'project_id',
        'last_message_at',
        'support_status',
        'priority',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    /**
     * The buyer participating in the conversation.
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'buyer_id');
    }

    /**
     * The developer participating in the conversation.
     */
    public function developer(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'developer_id');
    }

    /**
     * The optional project associated with the conversation.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * All messages in this conversation.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * The most recent message in this conversation.
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /**
     * Determine if a user ID is a participant in this conversation.
     */
    public function isParticipant(int|string|null $userId): bool
    {
        if (is_null($userId)) {
            return false;
        }

        return (int) $this->buyer_id === (int) $userId || (int) $this->developer_id === (int) $userId;
    }

    /**
     * Get the other participant in this conversation relative to a user ID.
     */
    public function getOtherParticipant(int|string|null $userId): ?Registration
    {
        if ((int) $this->buyer_id === (int) $userId) {
            return $this->developer;
        }

        if ((int) $this->developer_id === (int) $userId) {
            return $this->buyer;
        }

        return null;
    }
}


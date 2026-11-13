<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DeveloperNotification extends Notification
{
    use Queueable;

    /**
     * @param array $payload {
     *   type: string,          // e.g. category_approved, category_rejected, project_approved, etc.
     *   title: string,
     *   message: string,
     *   url?: string|null,
     *   related_id?: int|string|null,
     *   meta?: array|null
     * }
     */
    public function __construct(public array $payload)
    {
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification for database storage.
     */
    public function toDatabase(object $notifiable): array
    {
        return array_merge([
            'type' => 'general',
            'title' => 'Notification',
            'message' => '',
            'url' => null,
            'related_id' => null,
            'meta' => [],
        ], $this->payload);
    }

    /**
     * Fallback array representation.
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}


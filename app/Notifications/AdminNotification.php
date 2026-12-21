<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdminNotification extends Notification
{
    use Queueable;

    public function __construct(public array $payload) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => $this->payload['type'] ?? 'system',
            'title' => $this->payload['title'] ?? 'Admin Notification',
            'message' => $this->payload['message'] ?? '',
            'url' => $this->payload['url'] ?? route('admin.dashboard'),
            'related_id' => $this->payload['related_id'] ?? null,
        ];
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DuesNotice extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $title,
        private readonly string $message,
        private readonly string $url,
        private readonly string $notificationType = 'dues',
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'excerpt' => $this->message,
            'url' => $this->url,
            'category' => 'tagihan',
            'notification_type' => $this->notificationType,
        ];
    }

    public function notificationType(): string
    {
        return $this->notificationType;
    }

    public function pushPayload(): array
    {
        return [
            'title' => $this->title,
            'body' => $this->message,
            'url' => $this->url,
            'category' => $this->notificationType,
        ];
    }
}

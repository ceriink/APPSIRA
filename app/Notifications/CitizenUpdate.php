<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CitizenUpdate extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $category,
        private readonly string $title,
        private readonly string $message,
        private readonly string $url,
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
            'category' => $this->category,
            'notification_type' => $this->category,
        ];
    }

    public function pushPayload(): array
    {
        return [
            'title' => $this->title,
            'body' => str($this->message)->limit(180)->toString(),
            'url' => $this->url,
            'category' => $this->category,
        ];
    }
}

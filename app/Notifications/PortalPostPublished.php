<?php

namespace App\Notifications;

use App\Models\PortalPost;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PortalPostPublished extends Notification
{
    use Queueable;

    public function __construct(private readonly PortalPost $post) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->post->title,
            'category' => $this->post->category,
            'notification_type' => 'news',
            'excerpt' => $this->post->excerpt ?: str($this->post->body)->limit(180)->toString(),
            'url' => route('portal.posts.show', $this->post->slug),
            'image' => $this->post->image_path,
        ];
    }

    public function pushPayload(): array
    {
        return [
            'title' => $this->post->title,
            'body' => $this->post->excerpt ?: str($this->post->body)->limit(140)->toString(),
            'url' => route('portal.posts.show', $this->post->slug),
            'category' => $this->post->category,
        ];
    }
}

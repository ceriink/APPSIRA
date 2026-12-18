<?php

namespace App\Services;

use App\Jobs\SendWebPushNotification;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\Notification;
use InvalidArgumentException;

class NotificationDeliveryService
{
    public function sendToUser(User $recipient, Notification $notification, string $category, array $pushPayload): void
    {
        if ($recipient->role !== 'warga') {
            $recipient->notify($notification);

            return;
        }

        $this->validateCategory($category);
        $recipient->loadMissing(['notificationPreferences', 'pushSubscriptions']);
        $preference = $recipient->notificationPreferences->firstWhere('category', $category);

        if ($preference?->in_app_enabled ?? true) {
            $recipient->notify($notification);
        }

        if (
            ($preference?->push_enabled ?? true)
            && $recipient->pushSubscriptions->isNotEmpty()
            && config('webpush.public_key')
            && config('webpush.private_key')
        ) {
            SendWebPushNotification::dispatch($recipient->id, $pushPayload);
        }
    }

    public function sendToUsers(Builder $recipients, Notification $notification, string $category, array $pushPayload): int
    {
        $this->validateCategory($category);
        $sent = 0;
        $recipients
            ->where('role', 'warga')
            ->with(['notificationPreferences', 'pushSubscriptions'])
            ->chunkById(100, function ($users) use ($notification, $category, $pushPayload, &$sent): void {
                foreach ($users as $user) {
                    $this->sendToUser($user, $notification, $category, $pushPayload);
                    $sent++;
                }
            });

        return $sent;
    }

    private function validateCategory(string $category): void
    {
        if (! array_key_exists($category, NotificationPreference::CATEGORIES)) {
            throw new InvalidArgumentException('Kategori notifikasi tidak dikenal.');
        }
    }
}

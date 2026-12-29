<?php

namespace App\Services;

use App\Events\UserNotificationCreated;
use App\Models\User;
use App\Notifications\PlatformNotification;
use Throwable;

class Notifier
{
    public function notify(
        User $user,
        string $category,
        string $title,
        string $body,
        ?string $url = null,
        bool $sendEmail = false,
    ): void {
        if (! $user->wantsNotification($category)) {
            return;
        }

        $user->notify(new PlatformNotification(
            category: $category,
            title: $title,
            body: $body,
            url: $url,
            sendEmail: $sendEmail,
        ));

        try {
            if (config('broadcasting.default') !== 'null') {
                event(new UserNotificationCreated($user->id, [
                    'category' => $category,
                    'title' => $title,
                    'body' => $body,
                    'url' => $url,
                    'created_at' => now()->toIso8601String(),
                ]));
            }
        } catch (Throwable) {
        }
    }
}

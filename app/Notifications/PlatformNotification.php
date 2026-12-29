<?php

namespace App\Notifications;

use App\Mail\PlatformAlertMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PlatformNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $category,
        public readonly string $title,
        public readonly string $body,
        public readonly ?string $url = null,
        public readonly bool $sendEmail = false,
    ) {
        $this->onQueue((string) config('shagalni.queues.notifications', 'notifications'));
    }

    public function via(object $notifiable): array
    {
        if (method_exists($notifiable, 'wantsNotification') && ! $notifiable->wantsNotification($this->category)) {
            return [];
        }

        $channels = ['database'];

        if ($this->sendEmail && isset($notifiable->email) && is_string($notifiable->email)) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => $this->category,
            'title' => $this->title,
            'body' => $this->body,
            'url' => $this->url,
        ];
    }

    public function toMail(object $notifiable): PlatformAlertMail
    {
        return (new PlatformAlertMail(
            alertTitle: $this->title,
            alertBody: $this->body,
            actionUrl: $this->url,
            actionLabel: $this->url ? 'عرض التفاصيل' : null,
        ))->to($notifiable->email);
    }
}

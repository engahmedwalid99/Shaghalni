<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PlatformAlertMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $alertTitle,
        public readonly string $alertBody,
        public readonly ?string $actionUrl = null,
        public readonly ?string $actionLabel = null,
    ) {
        $this->onQueue((string) config('shagalni.queues.emails', 'emails'));
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->alertTitle.' — '.config('shagalni.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.platform-alert',
        );
    }
}

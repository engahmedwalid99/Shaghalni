<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpVerificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $code,
        public readonly int $expiryMinutes,
        public readonly string $purposeLabel,
    ) {
        $this->onQueue((string) config('shagalni.queues.emails', 'emails'));
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'رمز التحقق من '.config('shagalni.name').' — '.$this->purposeLabel,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp',
        );
    }
}

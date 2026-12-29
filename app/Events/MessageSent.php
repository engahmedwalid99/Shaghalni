<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $broadcastQueue = 'broadcasts';

    public function __construct(
        public readonly int $conversationId,
        public readonly array $payload,
    ) {}

    public static function fromMessage(Message $message, ?string $attachmentUrl = null): self
    {
        return new self(
            conversationId: $message->conversation_id,
            payload: [
                'id' => $message->id,
                'conversation_id' => $message->conversation_id,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender?->name,
                'type' => $message->type->value,
                'body' => $message->body,
                'system_event' => $message->system_event,
                'attachment' => $message->attachment ? [
                    'id' => $message->attachment->id,
                    'name' => $message->attachment->original_name,
                    'mime' => $message->attachment->detected_mime ?? $message->attachment->declared_mime,
                    'size' => $message->attachment->size_bytes,
                    'url' => $attachmentUrl,
                ] : null,
                'delivered_at' => $message->delivered_at?->toIso8601String(),
                'read_at' => $message->read_at?->toIso8601String(),
                'created_at' => $message->created_at?->toIso8601String(),
            ],
        );
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('conversation.'.$this->conversationId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return $this->payload;
    }
}

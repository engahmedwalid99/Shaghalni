<?php

namespace App\Actions\Chat;

use App\Enums\MessageType;
use App\Events\MessageRead;
use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\MediaAsset;
use App\Models\Message;
use App\Models\User;
use App\Services\AntiCircumventionFilter;
use App\Services\MediaStorageService;
use App\Services\Notifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class SendMessageAction
{
    public function __construct(
        private readonly AntiCircumventionFilter $filter,
        private readonly MediaStorageService $mediaStorage,
        private readonly Notifier $notifier,
    ) {}

    public function execute(Conversation $conversation, User $sender, ?string $body = null, ?MediaAsset $attachment = null): Message
    {
        if (! $conversation->involvesUser($sender)) {
            abort(403);
        }

        $trimmedBody = $body !== null ? trim($body) : '';
        $maxLen = (int) config('shagalni.chat.max_message_length', 4000);

        if ($trimmedBody === '' && $attachment === null) {
            throw ValidationException::withMessages([
                'body' => 'لا يمكن إرسال رسالة فارغة.',
            ]);
        }

        if (mb_strlen($trimmedBody) > $maxLen) {
            throw ValidationException::withMessages([
                'body' => "الحد الأقصى لطول الرسالة هو {$maxLen} حرف.",
            ]);
        }

        if ($attachment !== null && $attachment->owner_id !== $sender->id) {
            abort(403);
        }

        if ($trimmedBody !== '') {
            $check = $this->filter->enforceAndRecord($sender, $trimmedBody, 'message', $conversation->id);

            if (! $check['allowed']) {
                throw ValidationException::withMessages([
                    'body' => $check['message'],
                ]);
            }
        }

        $message = DB::transaction(function () use ($conversation, $sender, $trimmedBody, $attachment): Message {
            $locked = Conversation::query()->whereKey($conversation->id)->lockForUpdate()->firstOrFail();

            $message = Message::query()->create([
                'conversation_id' => $locked->id,
                'sender_id' => $sender->id,
                'type' => $attachment !== null ? MessageType::Attachment : MessageType::Text,
                'body' => $trimmedBody !== '' ? $trimmedBody : null,
                'attachment_id' => $attachment?->id,
                'delivered_at' => now(),
            ]);

            $updates = [
                'last_message_id' => $message->id,
                'last_message_at' => now(),
            ];

            if ($sender->id === $locked->client_id) {
                $updates['freelancer_unread_count'] = $locked->freelancer_unread_count + 1;
            } else {
                $updates['client_unread_count'] = $locked->client_unread_count + 1;
            }

            $locked->update($updates);

            return $message->load('sender:id,name', 'attachment');
        });

        $attachmentUrl = $attachment ? $this->mediaStorage->createTemporaryViewUrl($attachment) : null;

        try {
            if (config('broadcasting.default') !== 'null') {
                event(MessageSent::fromMessage($message, $attachmentUrl));
            }
        } catch (Throwable) {
        }

        $recipient = $conversation->otherParticipantFor($sender);

        if ($recipient) {
            $this->notifier->notify(
                user: $recipient,
                category: 'message',
                title: 'رسالة جديدة من '.$sender->name,
                body: $trimmedBody !== '' ? mb_substr($trimmedBody, 0, 100) : 'أرسل مرفقًا جديدًا داخل المحادثة.',
                url: route('messages.show', $conversation),
                sendEmail: false,
            );
        }

        return $message;
    }

    public function markRead(Conversation $conversation, User $reader): int
    {
        if (! $conversation->involvesUser($reader)) {
            abort(403);
        }

        $lastReadId = DB::transaction(function () use ($conversation, $reader): int {
            $locked = Conversation::query()->whereKey($conversation->id)->lockForUpdate()->firstOrFail();

            $latestIncoming = Message::query()
                ->where('conversation_id', $locked->id)
                ->where('sender_id', '!=', $reader->id)
                ->whereNotNull('sender_id')
                ->whereNull('read_at')
                ->orderByDesc('id')
                ->value('id');

            $now = now();

            if ($latestIncoming !== null) {
                Message::query()
                    ->where('conversation_id', $locked->id)
                    ->where('sender_id', '!=', $reader->id)
                    ->whereNotNull('sender_id')
                    ->whereNull('read_at')
                    ->update(['read_at' => $now]);
            }

            if ($reader->id === $locked->client_id) {
                $locked->update([
                    'client_unread_count' => 0,
                    'client_last_read_message_id' => max((int) $locked->client_last_read_message_id, (int) $locked->last_message_id),
                ]);

                return (int) $locked->client_last_read_message_id;
            }

            $locked->update([
                'freelancer_unread_count' => 0,
                'freelancer_last_read_message_id' => max((int) $locked->freelancer_last_read_message_id, (int) $locked->last_message_id),
            ]);

            return (int) $locked->freelancer_last_read_message_id;
        });

        try {
            if ($lastReadId > 0 && config('broadcasting.default') !== 'null') {
                event(new MessageRead($conversation->id, $reader->id, $lastReadId, now()->toIso8601String()));
            }
        } catch (Throwable) {
        }

        return $lastReadId;
    }
}

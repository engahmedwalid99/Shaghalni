<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'deal_id',
        'client_id',
        'freelancer_id',
        'last_message_id',
        'last_message_at',
        'client_last_read_message_id',
        'freelancer_last_read_message_id',
        'client_unread_count',
        'freelancer_unread_count',
    ];

    protected function casts(): array
    {
        return [
            'last_message_id' => 'integer',
            'last_message_at' => 'datetime',
            'client_last_read_message_id' => 'integer',
            'freelancer_last_read_message_id' => 'integer',
            'client_unread_count' => 'integer',
            'freelancer_unread_count' => 'integer',
        ];
    }

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function lastMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function involvesUser(User $user): bool
    {
        return $this->client_id === $user->id || $this->freelancer_id === $user->id;
    }

    public function unreadCountFor(User $user): int
    {
        if ($this->client_id === $user->id) {
            return $this->client_unread_count;
        }

        if ($this->freelancer_id === $user->id) {
            return $this->freelancer_unread_count;
        }

        return 0;
    }

    public function otherParticipantFor(User $user): ?User
    {
        return $this->client_id === $user->id ? $this->freelancer : $this->client;
    }
}

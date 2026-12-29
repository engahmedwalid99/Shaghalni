<?php

namespace App\Models;

use App\Enums\DealPendingAction;
use App\Enums\DealStatus;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Deal extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'proposal_id',
        'payment_id',
        'client_id',
        'freelancer_id',
        'gross_amount_cents',
        'commission_rate_bps',
        'commission_cents',
        'net_amount_cents',
        'status',
        'pending_action',
        'pending_by',
        'pending_at',
        'pending_note',
        'completed_at',
        'cancelled_at',
        'earnings_available_at',
        'earnings_released_at',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount_cents' => 'integer',
            'commission_rate_bps' => 'integer',
            'commission_cents' => 'integer',
            'net_amount_cents' => 'integer',
            'status' => DealStatus::class,
            'pending_action' => DealPendingAction::class,
            'pending_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'earnings_available_at' => 'datetime',
            'earnings_released_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function pendingByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pending_by');
    }

    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function involvesUser(User $user): bool
    {
        return $this->client_id === $user->id || $this->freelancer_id === $user->id;
    }

    public function formattedGrossAmount(): string
    {
        return Money::formatUsdCents($this->gross_amount_cents);
    }

    public function formattedNetAmount(): string
    {
        return Money::formatUsdCents($this->net_amount_cents);
    }

    public function formattedCommission(): string
    {
        return Money::formatUsdCents($this->commission_cents);
    }
}

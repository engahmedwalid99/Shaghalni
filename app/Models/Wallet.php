<?php

namespace App\Models;

use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'available_cents',
        'pending_cents',
        'held_withdrawal_cents',
        'total_earned_cents',
        'total_withdrawn_cents',
        'total_deposited_cents',
    ];

    protected function casts(): array
    {
        return [
            'available_cents' => 'integer',
            'pending_cents' => 'integer',
            'held_withdrawal_cents' => 'integer',
            'total_earned_cents' => 'integer',
            'total_withdrawn_cents' => 'integer',
            'total_deposited_cents' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function formattedAvailable(): string
    {
        return Money::formatUsdCents($this->available_cents);
    }

    public function formattedPending(): string
    {
        return Money::formatUsdCents($this->pending_cents);
    }

    public function formattedHeld(): string
    {
        return Money::formatUsdCents($this->held_withdrawal_cents);
    }

    public function formattedTotalEarned(): string
    {
        return Money::formatUsdCents($this->total_earned_cents);
    }

    public function formattedTotalWithdrawn(): string
    {
        return Money::formatUsdCents($this->total_withdrawn_cents);
    }
}

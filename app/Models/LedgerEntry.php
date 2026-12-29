<?php

namespace App\Models;

use App\Enums\LedgerDirection;
use App\Enums\LedgerStatus;
use App\Enums\LedgerType;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class LedgerEntry extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'type',
        'direction',
        'amount_cents',
        'balance_bucket',
        'status',
        'reference',
        'idempotency_key',
        'related_type',
        'related_id',
        'reversal_of_id',
        'available_at',
        'released_at',
        'description',
        'metadata',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => LedgerType::class,
            'direction' => LedgerDirection::class,
            'status' => LedgerStatus::class,
            'amount_cents' => 'integer',
            'available_at' => 'datetime',
            'released_at' => 'datetime',
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new LogicException('Ledger entries are append-only and cannot be updated.');
        });

        static::deleting(function (): void {
            throw new LogicException('Ledger entries are append-only and cannot be deleted.');
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function reversalOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reversal_of_id');
    }

    public function formattedAmount(): string
    {
        return Money::formatUsdCents($this->amount_cents);
    }
}

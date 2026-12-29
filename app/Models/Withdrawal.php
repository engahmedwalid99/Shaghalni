<?php

namespace App\Models;

use App\Enums\WithdrawalMethod;
use App\Enums\WithdrawalStatus;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Withdrawal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'reference',
        'idempotency_key',
        'amount_cents',
        'method',
        'account_details_encrypted',
        'status',
        'requires_enhanced_review',
        'rejection_reason',
        'transfer_reference',
        'reviewed_by',
        'reviewed_at',
        'transferred_by',
        'transferred_at',
    ];

    protected $hidden = [
        'account_details_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'amount_cents' => 'integer',
            'method' => WithdrawalMethod::class,
            'account_details_encrypted' => 'encrypted',
            'status' => WithdrawalStatus::class,
            'requires_enhanced_review' => 'boolean',
            'reviewed_at' => 'datetime',
            'transferred_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function transferrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'transferred_by');
    }

    public function formattedAmount(): string
    {
        return Money::formatUsdCents($this->amount_cents);
    }
}

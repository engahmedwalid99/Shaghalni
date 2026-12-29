<?php

namespace App\Models;

use App\Enums\PaymentGateway;
use App\Enums\PaymentPurpose;
use App\Enums\PaymentStatus;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'purpose',
        'project_id',
        'proposal_id',
        'gateway',
        'reference',
        'idempotency_key',
        'gateway_order_id',
        'gateway_transaction_id',
        'amount_usd_cents',
        'currency_charged',
        'exchange_rate_piasters',
        'amount_charged_minor',
        'status',
        'checkout_url',
        'failure_reason',
        'paid_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'purpose' => PaymentPurpose::class,
            'gateway' => PaymentGateway::class,
            'status' => PaymentStatus::class,
            'amount_usd_cents' => 'integer',
            'exchange_rate_piasters' => 'integer',
            'amount_charged_minor' => 'integer',
            'paid_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(PaymentEvent::class);
    }

    public function formattedUsdAmount(): string
    {
        return Money::formatUsdCents($this->amount_usd_cents);
    }

    public function formattedChargedAmount(): string
    {
        if ($this->currency_charged === 'EGP') {
            return Money::formatEgpPiasters($this->amount_charged_minor);
        }

        return Money::formatUsdCents($this->amount_charged_minor);
    }
}

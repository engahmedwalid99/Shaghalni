<?php

namespace App\Models;

use App\Enums\ProposalStatus;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'freelancer_id',
        'amount_cents',
        'commission_rate_bps',
        'commission_cents',
        'net_amount_cents',
        'duration_days',
        'cover_letter',
        'status',
        'client_responded_at',
        'editable_until',
        'accepted_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_cents' => 'integer',
            'commission_rate_bps' => 'integer',
            'commission_cents' => 'integer',
            'net_amount_cents' => 'integer',
            'duration_days' => 'integer',
            'status' => ProposalStatus::class,
            'client_responded_at' => 'datetime',
            'editable_until' => 'datetime',
            'accepted_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function deal(): HasOne
    {
        return $this->hasOne(Deal::class);
    }

    public function canBeEdited(): bool
    {
        return $this->status === ProposalStatus::Pending
            && $this->client_responded_at === null
            && $this->editable_until->isFuture();
    }

    public function formattedAmount(): string
    {
        return Money::formatUsdCents($this->amount_cents);
    }

    public function formattedNetAmount(): string
    {
        return Money::formatUsdCents($this->net_amount_cents);
    }

    public function formattedCommission(): string
    {
        return Money::formatUsdCents($this->commission_cents);
    }

    public function commissionPercent(): string
    {
        return number_format($this->commission_rate_bps / 100, $this->commission_rate_bps % 100 === 0 ? 0 : 2).'%';
    }
}

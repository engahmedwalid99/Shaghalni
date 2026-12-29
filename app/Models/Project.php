<?php

namespace App\Models;

use App\Enums\ExperienceLevel;
use App\Enums\ProjectStatus;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'title',
        'slug',
        'description',
        'budget_min_cents',
        'budget_max_cents',
        'duration_days',
        'deadline_at',
        'experience_level',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'accepted_proposal_id',
        'proposals_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'budget_min_cents' => 'integer',
            'budget_max_cents' => 'integer',
            'duration_days' => 'integer',
            'deadline_at' => 'date',
            'experience_level' => ExperienceLevel::class,
            'status' => ProjectStatus::class,
            'reviewed_at' => 'datetime',
            'accepted_proposal_id' => 'integer',
            'proposals_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class);
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }

    public function acceptedProposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class, 'accepted_proposal_id');
    }

    public function deal(): HasOne
    {
        return $this->hasOne(Deal::class);
    }

    public function formattedBudgetRange(): string
    {
        return Money::formatUsdCents($this->budget_min_cents).' – '.Money::formatUsdCents($this->budget_max_cents);
    }

    public function canAcceptProposals(): bool
    {
        return $this->status === ProjectStatus::Open && $this->accepted_proposal_id === null;
    }

    public function canBeEditedByClient(): bool
    {
        return $this->accepted_proposal_id === null
            && in_array($this->status, [ProjectStatus::PendingReview, ProjectStatus::Open, ProjectStatus::Rejected, ProjectStatus::Cancelled], true);
    }
}

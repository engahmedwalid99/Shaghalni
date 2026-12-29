<?php

namespace App\Models;

use App\Enums\UserRole;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'email_verified_at',
        'password',
        'google_id',
        'role',
        'admin_permissions',
        'is_active',
        'suspended_reason',
        'is_verified',
        'is_top_rated',
        'skill_verified_at',
        'verified_specialty_id',
        'avatar_path',
        'title',
        'nationality',
        'hourly_rate_cents',
        'bio',
        'rating_avg_x100',
        'rating_count',
        'completed_deals_count',
        'client_rating_avg_x100',
        'client_rating_count',
        'violation_count',
        'payout_method',
        'payout_details_encrypted',
        'security_cooldown_until',
        'security_cooldown_reason',
        'password_changed_at',
        'email_changed_at',
        'payout_changed_at',
        'failed_login_attempts',
        'locked_until',
        'pending_email',
        'notification_preferences',
        'locale',
        'last_seen_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'payout_details_encrypted',
        'google_id',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'admin_permissions' => 'array',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
            'is_top_rated' => 'boolean',
            'skill_verified_at' => 'datetime',
            'verified_specialty_id' => 'integer',
            'hourly_rate_cents' => 'integer',
            'rating_avg_x100' => 'integer',
            'rating_count' => 'integer',
            'completed_deals_count' => 'integer',
            'client_rating_avg_x100' => 'integer',
            'client_rating_count' => 'integer',
            'violation_count' => 'integer',
            'payout_details_encrypted' => 'encrypted',
            'security_cooldown_until' => 'datetime',
            'password_changed_at' => 'datetime',
            'email_changed_at' => 'datetime',
            'payout_changed_at' => 'datetime',
            'failed_login_attempts' => 'integer',
            'locked_until' => 'datetime',
            'notification_preferences' => 'array',
            'last_seen_at' => 'datetime',
        ];
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'client_id');
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class, 'freelancer_id');
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    public function clientDeals(): HasMany
    {
        return $this->hasMany(Deal::class, 'client_id');
    }

    public function freelancerDeals(): HasMany
    {
        return $this->hasMany(Deal::class, 'freelancer_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }

    public function kycVerifications(): HasMany
    {
        return $this->hasMany(KycVerification::class);
    }

    public function receivedReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'reviewee_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(UserSession::class);
    }

    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class);
    }

    public function emailCodes(): HasMany
    {
        return $this->hasMany(EmailVerificationCode::class);
    }

    public function assessmentAttempts(): HasMany
    {
        return $this->hasMany(AssessmentAttempt::class);
    }

    public function verifiedSpecialty(): BelongsTo
    {
        return $this->belongsTo(AssessmentSpecialty::class, 'verified_specialty_id');
    }

    public function hasPassedSkillAssessment(): bool
    {
        return $this->skill_verified_at !== null;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isClient(): bool
    {
        return $this->role === UserRole::Client;
    }

    public function isFreelancer(): bool
    {
        return $this->role === UserRole::Freelancer;
    }

    public function hasAdminPermission(string $permission): bool
    {
        if (! $this->isAdmin() || ! $this->is_active) {
            return false;
        }

        $permissions = $this->admin_permissions ?? [];

        return in_array('*', $permissions, true) || in_array($permission, $permissions, true);
    }

    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    public function isInWithdrawalCooldown(): bool
    {
        return $this->security_cooldown_until !== null && $this->security_cooldown_until->isFuture();
    }

    public function wantsNotification(string $type): bool
    {
        $preferences = $this->notification_preferences ?? [];

        return (bool) ($preferences[$type] ?? true);
    }

    public function formattedRating(): string
    {
        return number_format($this->rating_avg_x100 / 100, 1);
    }

    public function formattedClientRating(): string
    {
        return number_format($this->client_rating_avg_x100 / 100, 1);
    }

    public function formattedHourlyRate(): ?string
    {
        if ($this->hourly_rate_cents === null) {
            return null;
        }

        return Money::formatUsdCents($this->hourly_rate_cents);
    }

    public function avatarUrl(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        $diskName = (string) config('shagalni.media.public_disk', 'public');

        if (config("filesystems.disks.{$diskName}.driver") === 'local') {
            return '/storage/'.ltrim($this->avatar_path, '/');
        }

        return Storage::disk($diskName)->url($this->avatar_path);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/u', trim($this->name)) ?: [];
        $first = mb_substr($parts[0] ?? 'ش', 0, 1);
        $second = isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '';

        return $first.($second !== '' ? ' '.$second : '');
    }
}

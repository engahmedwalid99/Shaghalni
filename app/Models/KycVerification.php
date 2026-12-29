<?php

namespace App\Models;

use App\Enums\KycStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KycVerification extends Model
{
    protected $fillable = [
        'user_id',
        'front_asset_id',
        'back_asset_id',
        'selfie_asset_id',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'retention_delete_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => KycStatus::class,
            'reviewed_at' => 'datetime',
            'retention_delete_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function frontAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'front_asset_id');
    }

    public function backAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'back_asset_id');
    }

    public function selfieAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'selfie_asset_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}

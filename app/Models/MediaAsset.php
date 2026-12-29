<?php

namespace App\Models;

use App\Enums\MediaPurpose;
use App\Enums\MediaStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaAsset extends Model
{
    protected $fillable = [
        'owner_id',
        'purpose',
        'disk',
        'path',
        'thumbnail_path',
        'original_name',
        'declared_mime',
        'detected_mime',
        'size_bytes',
        'sha256',
        'status',
        'is_private',
        'rejection_reason',
        'retain_until',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'purpose' => MediaPurpose::class,
            'status' => MediaStatus::class,
            'size_bytes' => 'integer',
            'is_private' => 'boolean',
            'retain_until' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}

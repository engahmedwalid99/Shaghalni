<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Violation extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'context',
        'context_id',
        'detected_types',
        'severity',
        'excerpt_masked',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'detected_types' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentQuestion extends Model
{
    protected $fillable = [
        'specialty_id',
        'question',
        'options',
        'correct_index',
        'difficulty',
    ];

    protected $hidden = [
        'correct_index',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'correct_index' => 'integer',
        ];
    }

    public function specialty(): BelongsTo
    {
        return $this->belongsTo(AssessmentSpecialty::class, 'specialty_id');
    }
}

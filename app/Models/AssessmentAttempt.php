<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'specialty_id',
        'question_ids',
        'answers',
        'correct_count',
        'total_count',
        'score_percent',
        'passed',
        'started_at',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'question_ids' => 'array',
            'answers' => 'array',
            'correct_count' => 'integer',
            'total_count' => 'integer',
            'score_percent' => 'integer',
            'passed' => 'boolean',
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function specialty(): BelongsTo
    {
        return $this->belongsTo(AssessmentSpecialty::class, 'specialty_id');
    }

    public function gradeLabel(): string
    {
        if (! $this->passed) {
            return 'لم يجتز';
        }

        return match (true) {
            $this->score_percent >= 90 => 'ممتاز',
            $this->score_percent >= 80 => 'جيد جدًا',
            default => 'جيد',
        };
    }

    public function gradeTone(): string
    {
        if (! $this->passed) {
            return 'rose';
        }

        return match (true) {
            $this->score_percent >= 90 => 'emerald',
            $this->score_percent >= 80 => 'sky',
            default => 'amber',
        };
    }
}

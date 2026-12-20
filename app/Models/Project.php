<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'title', 'description', 'budget_min', 'budget_max', 'deadline'])]
class Project extends Model
{
    public const PENDING = 'pending';         // بانتظار موافقة الأدمن
    public const APPROVED = 'approved';       // منشور ومفتوح للعروض
    public const REJECTED = 'rejected';       // مرفوض من الأدمن
    public const IN_PROGRESS = 'in_progress'; // تم قبول عرض وبدأ التنفيذ
    public const COMPLETED = 'completed';

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'approved_at' => 'datetime',
            'completed_at' => 'datetime',
            'budget_min' => 'decimal:2',
            'budget_max' => 'decimal:2',
        ];
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::APPROVED);
    }

    /** العميل يقدر يعدّل المشروع قبل النشر أو بعد الرفض فقط */
    public function isEditable(): bool
    {
        return in_array($this->status, [self::PENDING, self::REJECTED], true);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }
}

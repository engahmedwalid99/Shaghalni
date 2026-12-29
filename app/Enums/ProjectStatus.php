<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case PendingReview = 'pending_review';
    case Open = 'open';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::PendingReview => 'قيد المراجعة',
            self::Open => 'مفتوح',
            self::InProgress => 'قيد التنفيذ',
            self::Completed => 'مكتمل',
            self::Rejected => 'مرفوض',
            self::Cancelled => 'ملغى',
            self::Closed => 'مغلق',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::PendingReview => 'amber',
            self::Open => 'emerald',
            self::InProgress => 'sky',
            self::Completed => 'emerald',
            self::Rejected => 'rose',
            self::Cancelled => 'zinc',
            self::Closed => 'zinc',
        };
    }
}

<?php

namespace App\Enums;

enum WithdrawalStatus: string
{
    case PendingReview = 'pending_review';
    case Approved = 'approved';
    case Transferred = 'transferred';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::PendingReview => 'قيد المراجعة',
            self::Approved => 'تمت الموافقة',
            self::Transferred => 'تم التحويل',
            self::Rejected => 'مرفوض',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::PendingReview => 'amber',
            self::Approved => 'sky',
            self::Transferred => 'emerald',
            self::Rejected => 'rose',
        };
    }
}

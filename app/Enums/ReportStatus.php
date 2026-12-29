<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Open = 'open';
    case Investigating = 'investigating';
    case Resolved = 'resolved';
    case Dismissed = 'dismissed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'مفتوح',
            self::Investigating => 'قيد المراجعة',
            self::Resolved => 'تم الحل',
            self::Dismissed => 'مرفوض',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Open => 'rose',
            self::Investigating => 'amber',
            self::Resolved => 'emerald',
            self::Dismissed => 'zinc',
        };
    }
}

<?php

namespace App\Enums;

enum DealStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'نشطة',
            self::Completed => 'مكتملة',
            self::Cancelled => 'ملغاة',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Active => 'sky',
            self::Completed => 'emerald',
            self::Cancelled => 'zinc',
        };
    }
}

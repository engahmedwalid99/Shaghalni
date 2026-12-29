<?php

namespace App\Enums;

enum LedgerStatus: string
{
    case Pending = 'pending';
    case Posted = 'posted';
    case Released = 'released';
    case Reversed = 'reversed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'معلّق',
            self::Posted => 'مثبّت',
            self::Released => 'متاح',
            self::Reversed => 'معكوس',
        };
    }
}

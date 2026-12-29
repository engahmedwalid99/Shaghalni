<?php

namespace App\Enums;

enum UserRole: string
{
    case Client = 'client';
    case Freelancer = 'freelancer';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Client => 'عميل',
            self::Freelancer => 'مستقل',
            self::Admin => 'مشرف',
        };
    }
}

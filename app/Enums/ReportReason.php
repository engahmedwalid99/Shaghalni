<?php

namespace App\Enums;

enum ReportReason: string
{
    case Spam = 'spam';
    case Abuse = 'abuse';
    case Fraud = 'fraud';
    case OffPlatform = 'off_platform';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Spam => 'إزعاج أو رسائل متكررة',
            self::Abuse => 'إساءة أو ألفاظ غير لائقة',
            self::Fraud => 'احتيال أو تضليل',
            self::OffPlatform => 'طلب تعامل خارج المنصة',
            self::Other => 'سبب آخر',
        };
    }
}

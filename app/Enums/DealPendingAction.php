<?php

namespace App\Enums;

enum DealPendingAction: string
{
    case Delivery = 'delivery';
    case Cancel = 'cancel';

    public function label(): string
    {
        return match ($this) {
            self::Delivery => 'طلب تسليم العمل',
            self::Cancel => 'طلب إلغاء الصفقة',
        };
    }
}

<?php

namespace App\Enums;

enum LedgerType: string
{
    case Payment = 'payment';
    case Earning = 'earning';
    case Refund = 'refund';
    case Withdrawal = 'withdrawal';
    case Deposit = 'deposit';
    case Adjustment = 'adjustment';

    public function label(): string
    {
        return match ($this) {
            self::Payment => 'دفع صفقة',
            self::Earning => 'أرباح مشروع',
            self::Refund => 'استرداد',
            self::Withdrawal => 'سحب رصيد',
            self::Deposit => 'إيداع رصيد',
            self::Adjustment => 'تسوية',
        };
    }
}

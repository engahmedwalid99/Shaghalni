<?php

namespace App\Enums;

enum WithdrawalMethod: string
{
    case BankTransfer = 'bank_transfer';
    case VodafoneCash = 'vodafone_cash';
    case Instapay = 'instapay';
    case PayPal = 'paypal';
    case Wise = 'wise';

    public function label(): string
    {
        return match ($this) {
            self::BankTransfer => 'تحويل بنكي',
            self::VodafoneCash => 'فودافون كاش',
            self::Instapay => 'إنستا باي (InstaPay)',
            self::PayPal => 'PayPal',
            self::Wise => 'Wise',
        };
    }
}

<?php

namespace App\Enums;

enum PaymentGateway: string
{
    case Paymob = 'paymob';
    case PayPal = 'paypal';
    case Wallet = 'wallet';

    public function label(): string
    {
        return match ($this) {
            self::Paymob => 'Paymob (بطاقة / محفظة)',
            self::PayPal => 'PayPal',
            self::Wallet => 'رصيد المحفظة',
        };
    }
}

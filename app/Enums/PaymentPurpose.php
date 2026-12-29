<?php

namespace App\Enums;

enum PaymentPurpose: string
{
    case ProposalEscrow = 'proposal_escrow';
    case WalletTopup = 'wallet_topup';

    public function label(): string
    {
        return match ($this) {
            self::ProposalEscrow => 'تمويل صفقة (Escrow)',
            self::WalletTopup => 'شحن المحفظة',
        };
    }
}

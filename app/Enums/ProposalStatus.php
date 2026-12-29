<?php

namespace App\Enums;

enum ProposalStatus: string
{
    case Pending = 'pending';
    case Rejected = 'rejected';
    case Accepted = 'accepted';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'معلّق',
            self::Rejected => 'مرفوض',
            self::Accepted => 'مقبول',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::Rejected => 'rose',
            self::Accepted => 'emerald',
        };
    }
}

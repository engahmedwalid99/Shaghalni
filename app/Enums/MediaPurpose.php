<?php

namespace App\Enums;

enum MediaPurpose: string
{
    case KycFront = 'kyc_front';
    case KycBack = 'kyc_back';
    case KycSelfie = 'kyc_selfie';
    case ChatAttachment = 'chat_attachment';
    case Avatar = 'avatar';

    public function isPrivate(): bool
    {
        return $this !== self::Avatar;
    }
}

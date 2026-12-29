<?php

namespace App\Policies;

use App\Models\KycVerification;
use App\Models\User;

class KycVerificationPolicy
{
    public function view(User $user, KycVerification $kyc): bool
    {
        return $kyc->user_id === $user->id || $user->hasAdminPermission('kyc');
    }

    public function review(User $user): bool
    {
        return $user->hasAdminPermission('kyc');
    }
}

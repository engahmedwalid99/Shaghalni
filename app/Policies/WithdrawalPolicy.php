<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Withdrawal;

class WithdrawalPolicy
{
    public function view(User $user, Withdrawal $withdrawal): bool
    {
        return $withdrawal->user_id === $user->id || $user->hasAdminPermission('withdrawals');
    }

    public function manage(User $user): bool
    {
        return $user->hasAdminPermission('withdrawals');
    }
}

<?php

namespace App\Actions\Wallet;

use App\Models\User;
use App\Models\Wallet;

class EnsureWalletAction
{
    public function execute(User $user): Wallet
    {
        return Wallet::query()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'available_cents' => 0,
                'pending_cents' => 0,
                'held_withdrawal_cents' => 0,
                'total_earned_cents' => 0,
                'total_withdrawn_cents' => 0,
                'total_deposited_cents' => 0,
            ],
        );
    }

    public function lockForUser(User $user): Wallet
    {
        $this->execute($user);

        return Wallet::query()
            ->where('user_id', $user->id)
            ->lockForUpdate()
            ->firstOrFail();
    }
}

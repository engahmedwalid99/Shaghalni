<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\User;

class DealPolicy
{
    public function view(User $user, Deal $deal): bool
    {
        return $deal->involvesUser($user) || $user->hasAdminPermission('reports');
    }

    public function deliver(User $user, Deal $deal): bool
    {
        return $deal->freelancer_id === $user->id;
    }

    public function confirmOrRevise(User $user, Deal $deal): bool
    {
        return $deal->client_id === $user->id;
    }

    public function cancel(User $user, Deal $deal): bool
    {
        return $deal->involvesUser($user);
    }

    public function review(User $user, Deal $deal): bool
    {
        return $deal->involvesUser($user) && $deal->status->value === 'completed';
    }
}

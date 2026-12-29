<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;

class ConversationPolicy
{
    public function view(User $user, Conversation $conversation): bool
    {
        return $conversation->involvesUser($user) || $user->hasAdminPermission('reports');
    }

    public function send(User $user, Conversation $conversation): bool
    {
        return $conversation->involvesUser($user) && $user->is_active;
    }

    public function report(User $user, Conversation $conversation): bool
    {
        return $conversation->involvesUser($user);
    }
}

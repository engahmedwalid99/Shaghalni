<?php

namespace App\Actions\Auth;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Validation\ValidationException;

class SwitchUserRoleAction
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function execute(User $user, UserRole $targetRole): User
    {
        if ($user->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'لا يمكن تبديل دور حساب المشرف.',
            ]);
        }

        if ($targetRole === UserRole::Admin) {
            throw ValidationException::withMessages([
                'role' => 'الدور المحدد غير صالح.',
            ]);
        }

        $previous = $user->role->value;
        $user->forceFill(['role' => $targetRole])->save();

        $this->audit->log('auth.role_switched', $user, $user, [
            'from' => $previous,
            'to' => $targetRole->value,
        ]);

        return $user;
    }
}

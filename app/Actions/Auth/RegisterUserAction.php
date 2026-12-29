<?php

namespace App\Actions\Auth;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\Wallet;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class RegisterUserAction
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function execute(array $data): User
    {
        $role = UserRole::from($data['role']);

        if ($role === UserRole::Admin) {
            throw new InvalidArgumentException('Cannot self-register as admin.');
        }

        return DB::transaction(function () use ($data, $role): User {
            $baseSlug = Str::slug((string) Str::before($data['email'], '@')) ?: 'user';
            $username = $baseSlug.'-'.Str::lower(Str::random(5));

            $user = User::query()->create([
                'name' => trim($data['name']),
                'username' => $username,
                'email' => strtolower(trim($data['email'])),
                'password' => $data['password'],
                'role' => $role,
                'is_active' => true,
                'locale' => 'ar',
                'notification_preferences' => [
                    'proposal_new' => true,
                    'proposal_decision' => true,
                    'payment' => true,
                    'message' => true,
                    'deal_delivery' => true,
                    'deal_cancel' => true,
                    'earnings' => true,
                    'withdrawal' => true,
                    'project_status' => true,
                    'kyc' => true,
                ],
            ]);

            Wallet::query()->create([
                'user_id' => $user->id,
            ]);

            $this->audit->log('auth.registered', $user, $user, [
                'role' => $role->value,
            ]);

            return $user;
        });
    }
}

<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Models\UserSession;
use Illuminate\Support\Facades\DB;

class RevokeUserSessionsAction
{
    public function execute(User $user, ?string $exceptSessionId = null): void
    {
        $query = UserSession::query()
            ->where('user_id', $user->id)
            ->whereNull('revoked_at');

        if ($exceptSessionId !== null) {
            $query->where('session_id', '!=', $exceptSessionId);
        }

        $sessionIds = $query->pluck('session_id')->all();

        $query->update(['revoked_at' => now()]);

        if ($sessionIds !== [] && config('session.driver') === 'database') {
            DB::table((string) config('session.table', 'sessions'))
                ->whereIn('id', $sessionIds)
                ->delete();
        }
    }

    public function revokeSingle(User $user, UserSession $userSession): void
    {
        if ($userSession->user_id !== $user->id) {
            abort(403);
        }

        $userSession->update(['revoked_at' => now()]);

        if (config('session.driver') === 'database') {
            DB::table((string) config('session.table', 'sessions'))
                ->where('id', $userSession->session_id)
                ->delete();
        }
    }
}

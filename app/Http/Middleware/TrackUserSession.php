<?php

namespace App\Http\Middleware;

use App\Models\UserSession;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackUserSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $request->hasSession()) {
            $sessionId = $request->session()->getId();
            $existing = UserSession::query()
                ->where('session_id', $sessionId)
                ->first();

            if ($existing && $existing->revoked_at !== null) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['email' => 'انتهت هذه الجلسة أو تم تسجيل الخروج منها من جهاز آخر.']);
            }

            if (! $existing) {
                UserSession::query()->create([
                    'user_id' => $user->id,
                    'session_id' => $sessionId,
                    'ip_address' => $request->ip(),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 512),
                    'device_label' => $this->deviceLabel((string) $request->userAgent()),
                    'last_active_at' => now(),
                ]);
            } elseif ($existing->last_active_at === null || $existing->last_active_at->diffInMinutes(now()) >= 5) {
                $existing->update([
                    'last_active_at' => now(),
                    'ip_address' => $request->ip(),
                ]);
            }
        }

        return $next($request);
    }

    private function deviceLabel(string $agent): string
    {
        $os = 'جهاز';

        if (str_contains($agent, 'Windows')) {
            $os = 'Windows';
        } elseif (str_contains($agent, 'Mac OS')) {
            $os = 'macOS';
        } elseif (str_contains($agent, 'Android')) {
            $os = 'Android';
        } elseif (str_contains($agent, 'iPhone') || str_contains($agent, 'iPad')) {
            $os = 'iOS';
        } elseif (str_contains($agent, 'Linux')) {
            $os = 'Linux';
        }

        $browser = 'متصفح';

        if (str_contains($agent, 'Edg/')) {
            $browser = 'Edge';
        } elseif (str_contains($agent, 'Chrome/')) {
            $browser = 'Chrome';
        } elseif (str_contains($agent, 'Firefox/')) {
            $browser = 'Firefox';
        } elseif (str_contains($agent, 'Safari/')) {
            $browser = 'Safari';
        }

        return $browser.' · '.$os;
    }
}

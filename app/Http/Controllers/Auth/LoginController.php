<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request, AuditLogger $audit): RedirectResponse
    {
        $email = strtolower(trim((string) $request->validated('email')));
        $user = User::query()->where('email', $email)->first();

        if ($user && $user->isLocked()) {
            $minutes = max(1, (int) ceil(now()->diffInSeconds($user->locked_until, false) / 60));

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => "تم قفل الحساب مؤقتًا بسبب محاولات دخول متكررة. حاول بعد {$minutes} دقيقة."]);
        }

        if (! $user || ! $user->password || ! Hash::check((string) $request->validated('password'), $user->password)) {
            if ($user) {
                $maxAttempts = (int) config('shagalni.auth.max_login_attempts', 5);
                $lockoutMinutes = (int) config('shagalni.auth.lockout_minutes', 15);
                $attempts = $user->failed_login_attempts + 1;

                $user->forceFill([
                    'failed_login_attempts' => $attempts,
                    'locked_until' => $attempts >= $maxAttempts ? now()->addMinutes($lockoutMinutes) : null,
                ])->save();

                $audit->log('auth.login_failed', $user, $user, ['attempts' => $attempts]);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'بيانات الدخول غير صحيحة.']);
        }

        if (! $user->is_active) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'تم إيقاف هذا الحساب. يرجى التواصل مع الدعم.']);
        }

        $user->forceFill([
            'failed_login_attempts' => 0,
            'locked_until' => null,
            'last_seen_at' => now(),
        ])->save();

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $audit->log('auth.login_succeeded', $user, $user);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.overview'));
        }

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            $audit->log('auth.logout', $user, $user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

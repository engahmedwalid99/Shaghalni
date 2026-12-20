<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * الاستخدام في الـ routes:  ->middleware('role:admin')  أو  'role:client,freelancer'
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // حساب موقوف: نطلّعه فورًا حتى لو كان مسجّل دخول
        if ($user && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'الحساب ده موقوف. تواصل مع الإدارة.']);
        }

        abort_unless($user && in_array($user->role, $roles, true), 403, 'مش مسموحلك تدخل الصفحة دي.');

        return $next($request);
    }
}

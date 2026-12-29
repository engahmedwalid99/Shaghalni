<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\RevokeUserSessionsAction;
use App\Http\Controllers\Controller;
use App\Mail\PasswordResetMail;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function requestForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
        ]);

        $user = User::query()->where('email', strtolower($validated['email']))->first();

        if ($user) {
            $minutes = (int) config('shagalni.auth.reset_link_minutes', 30);
            $url = URL::temporarySignedRoute(
                'password.reset',
                now()->addMinutes($minutes),
                [
                    'user' => $user->id,
                    'sig' => sha1((string) $user->password.'|'.$user->email),
                ],
            );

            Mail::to($user->email)->queue(new PasswordResetMail($url, $minutes));
        }

        return back()->with('status', 'إذا كان البريد الإلكتروني مسجلًا لدينا، فقد أرسلنا رابط إعادة تعيين صالحًا لمدة محدودة.');
    }

    public function resetForm(Request $request, User $user): View
    {
        $expected = sha1((string) $user->password.'|'.$user->email);
        abort_unless(hash_equals($expected, (string) $request->query('sig', '')), 403, 'الرابط غير صالح أو استُخدم مسبقًا.');

        return view('auth.reset-password', [
            'user' => $user,
            'sig' => (string) $request->query('sig', ''),
            'submitUrl' => $request->fullUrl(),
        ]);
    }

    public function reset(
        Request $request,
        User $user,
        SettingsService $settings,
        RevokeUserSessionsAction $revokeSessions,
        AuditLogger $audit,
    ): RedirectResponse {
        $expected = sha1((string) $user->password.'|'.$user->email);
        abort_unless(hash_equals($expected, (string) $request->query('sig', '')), 403, 'الرابط غير صالح أو استُخدم مسبقًا.');

        $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
        ]);

        $cooldownHours = $settings->securityCooldownHours();

        $user->forceFill([
            'password' => $request->input('password'),
            'password_changed_at' => now(),
            'failed_login_attempts' => 0,
            'locked_until' => null,
            'security_cooldown_until' => $cooldownHours > 0 ? now()->addHours($cooldownHours) : $user->security_cooldown_until,
            'security_cooldown_reason' => $cooldownHours > 0 ? 'إعادة تعيين كلمة المرور' : $user->security_cooldown_reason,
        ])->save();

        $revokeSessions->execute($user);
        $audit->log('auth.password_reset', $user, $user);

        return redirect()->route('login')->with('status', 'تمت إعادة تعيين كلمة المرور بنجاح. يمكنك تسجيل الدخول الآن.');
    }
}

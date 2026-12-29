<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'تسجيل الدخول عبر Google غير مفعّل حاليًا في بيئة التشغيل هذه.']);
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request, AuditLogger $audit): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'تسجيل الدخول عبر Google غير مفعّل حاليًا.']);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return redirect()->route('login')
                ->withErrors(['email' => 'تعذّر إتمام المصادقة مع Google. يرجى المحاولة مجددًا.']);
        }

        $email = strtolower((string) $googleUser->getEmail());

        if ($email === '') {
            return redirect()->route('login')
                ->withErrors(['email' => 'لم يوفر حساب Google بريدًا إلكترونيًا صالحًا.']);
        }

        $user = User::query()
            ->where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if (! $user) {
            $baseSlug = Str::slug((string) Str::before($email, '@')) ?: 'user';
            $user = User::query()->create([
                'name' => $googleUser->getName() ?: $baseSlug,
                'username' => $baseSlug.'-'.Str::lower(Str::random(5)),
                'email' => $email,
                'email_verified_at' => now(),
                'google_id' => $googleUser->getId(),
                'role' => UserRole::Client,
                'is_active' => true,
                'locale' => 'ar',
            ]);

            Wallet::query()->firstOrCreate(['user_id' => $user->id]);
            $audit->log('auth.google_registered', $user, $user);
        } else {
            if (! $user->is_active) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'تم إيقاف حسابك. يرجى التواصل مع الدعم.']);
            }

            if (! $user->google_id) {
                $user->forceFill([
                    'google_id' => $googleUser->getId(),
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $audit->log('auth.google_login', $user, $user);

        return redirect()->intended($user->isAdmin() ? route('admin.overview') : route('dashboard'));
    }

    private function isConfigured(): bool
    {
        return (string) config('services.google.client_id') !== ''
            && (string) config('services.google.client_secret') !== '';
    }
}

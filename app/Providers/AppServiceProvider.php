<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        if (app()->isProduction() || str_starts_with((string) config('app.url'), 'https://') || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        Password::defaults(function (): Password {
            $rule = Password::min(10)->letters()->numbers();

            return app()->isProduction()
                ? $rule->mixedCase()->uncompromised()
                : $rule;
        });

        Gate::define('admin.section', function (User $user, string $section): bool {
            return $user->hasAdminPermission($section);
        });

        RateLimiter::for('login', function (Request $request): array {
            $email = strtolower((string) $request->input('email', ''));

            return [
                Limit::perMinute(10)->by($request->ip()),
                Limit::perMinute(5)->by($email.'|'.$request->ip()),
            ];
        });

        RateLimiter::for('register', fn (Request $request): Limit => Limit::perMinute(6)->by($request->ip()));

        RateLimiter::for('otp', fn (Request $request): array => [
            Limit::perMinute(5)->by((string) ($request->user()?->id ?: $request->ip())),
            Limit::perHour(20)->by($request->ip()),
        ]);

        RateLimiter::for('reset', fn (Request $request): Limit => Limit::perMinute(5)->by($request->ip()));

        RateLimiter::for('payments', fn (Request $request): Limit => Limit::perMinute(10)->by((string) ($request->user()?->id ?: $request->ip())));

        RateLimiter::for('withdrawals', fn (Request $request): Limit => Limit::perMinute(5)->by((string) ($request->user()?->id ?: $request->ip())));

        RateLimiter::for('chat', fn (Request $request): Limit => Limit::perMinute(30)->by((string) ($request->user()?->id ?: $request->ip())));

        RateLimiter::for('search', fn (Request $request): Limit => Limit::perMinute(45)->by($request->ip()));

        RateLimiter::for('media', fn (Request $request): Limit => Limit::perMinute(20)->by((string) ($request->user()?->id ?: $request->ip())));

        RateLimiter::for('webhooks', fn (Request $request): Limit => Limit::perMinute(120)->by($request->ip()));
    }
}

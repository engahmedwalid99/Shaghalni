<?php

namespace App\Services;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SettingsService
{
    private const CACHE_KEY = 'shagalni:app_settings';

    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, 3600, function (): array {
            try {
                if (! Schema::hasTable('app_settings')) {
                    return [];
                }

                return AppSetting::query()
                    ->pluck('value', 'key')
                    ->map(static fn (mixed $value): string => (string) $value)
                    ->all();
            } catch (Throwable) {
                return [];
            }
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        return $all[$key] ?? $default;
    }

    public function set(string $key, scalar|string|int|bool $value, ?int $updatedBy = null): void
    {
        AppSetting::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value,
                'updated_by' => $updatedBy,
                'updated_at' => now(),
            ],
        );

        $this->forget();
    }

    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function commissionRateBps(): int
    {
        $value = (int) $this->get('commission_rate_bps', config('shagalni.commission_rate_bps', 1000));

        return max(0, min(5000, $value));
    }

    public function egpRatePiasters(): int
    {
        $value = (int) $this->get('egp_rate_piasters', config('shagalni.egp_rate_piasters', 5000));

        return max(100, $value);
    }

    public function holdBusinessDays(): int
    {
        $value = (int) $this->get('earnings_hold_business_days', config('shagalni.wallet.earnings_hold_business_days', 14));

        return max(0, min(90, $value));
    }

    public function withdrawalMinCents(): int
    {
        return max(100, (int) $this->get('withdrawal_min_cents', config('shagalni.wallet.withdrawal_min_cents', 1000)));
    }

    public function withdrawalDailyLimitCents(): int
    {
        return max(1000, (int) $this->get('withdrawal_daily_limit_cents', config('shagalni.wallet.withdrawal_daily_limit_cents', 50000)));
    }

    public function securityCooldownHours(): int
    {
        return max(0, (int) $this->get('security_cooldown_hours', config('shagalni.wallet.security_cooldown_hours', 72)));
    }

    public function requireKycForFirstWithdrawal(): bool
    {
        $raw = $this->get('require_kyc_for_first_withdrawal', config('shagalni.wallet.require_kyc_for_first_withdrawal', true));

        return in_array($raw, [true, 1, '1', 'true'], true);
    }
}

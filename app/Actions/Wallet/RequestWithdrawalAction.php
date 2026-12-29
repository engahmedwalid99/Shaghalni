<?php

namespace App\Actions\Wallet;

use App\Enums\LedgerDirection;
use App\Enums\LedgerStatus;
use App\Enums\LedgerType;
use App\Enums\WithdrawalMethod;
use App\Enums\WithdrawalStatus;
use App\Models\LedgerEntry;
use App\Models\User;
use App\Models\Withdrawal;
use App\Services\AuditLogger;
use App\Services\Notifier;
use App\Services\SettingsService;
use App\ValueObjects\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RequestWithdrawalAction
{
    public function __construct(
        private readonly EnsureWalletAction $wallets,
        private readonly SettingsService $settings,
        private readonly AuditLogger $audit,
        private readonly Notifier $notifier,
    ) {}

    public function execute(
        User $user,
        string $amountDollars,
        WithdrawalMethod $method,
        string $accountDetails,
        ?string $idempotencyKey = null,
    ): Withdrawal {
        if ($idempotencyKey !== null && $idempotencyKey !== '') {
            $existing = Withdrawal::query()
                ->where('idempotency_key', $idempotencyKey)
                ->where('user_id', $user->id)
                ->first();

            if ($existing) {
                return $existing;
            }
        }

        if ($user->isInWithdrawalCooldown()) {
            $until = $user->security_cooldown_until?->format('Y-m-d H:i');
            $reason = $user->security_cooldown_reason ?? 'تغيير إعدادات أمنية حساسة';

            throw ValidationException::withMessages([
                'amount' => "السحب معلّق مؤقتًا لمدة 72 ساعة بسبب: {$reason}. يُفتح السحب في {$until}.",
            ]);
        }

        if ($this->settings->requireKycForFirstWithdrawal() && ! $user->is_verified) {
            throw ValidationException::withMessages([
                'amount' => 'يتطلب السحب توثيق الهوية أولًا. يرجى إكمال توثيق الهوية من صفحة الإعدادات.',
            ]);
        }

        $minCents = $this->settings->withdrawalMinCents();
        $amount = Money::fromDecimalString($amountDollars, 'USD');

        if ($amount->toCents() < $minCents) {
            throw ValidationException::withMessages([
                'amount' => 'الحد الأدنى لطلب السحب هو '.Money::formatUsdCents($minCents).'.',
            ]);
        }

        $dailyLimitCents = $this->settings->withdrawalDailyLimitCents();

        $withdrawal = DB::transaction(function () use ($user, $amount, $method, $accountDetails, $idempotencyKey, $dailyLimitCents): Withdrawal {
            $wallet = $this->wallets->lockForUser($user);

            if ($wallet->available_cents < $amount->toCents()) {
                throw ValidationException::withMessages([
                    'amount' => 'رصيدك القابل للسحب غير كافٍ لهذا الطلب.',
                ]);
            }

            $todaySumCents = (int) Withdrawal::query()
                ->where('user_id', $user->id)
                ->where('status', '!=', WithdrawalStatus::Rejected)
                ->where('created_at', '>=', now()->subDay())
                ->sum('amount_cents');

            $requiresEnhancedReview = ($todaySumCents + $amount->toCents()) > $dailyLimitCents;
            $reference = 'SHG-WD-'.strtoupper(Str::random(10));

            $withdrawal = Withdrawal::query()->create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'reference' => $reference,
                'idempotency_key' => $idempotencyKey ?: $reference,
                'amount_cents' => $amount->toCents(),
                'method' => $method,
                'account_details_encrypted' => trim($accountDetails),
                'status' => WithdrawalStatus::PendingReview,
                'requires_enhanced_review' => $requiresEnhancedReview,
            ]);

            $wallet->decrement('available_cents', $amount->toCents());
            $wallet->increment('held_withdrawal_cents', $amount->toCents());

            LedgerEntry::query()->create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'type' => LedgerType::Withdrawal,
                'direction' => LedgerDirection::Debit,
                'amount_cents' => $amount->toCents(),
                'balance_bucket' => 'withdrawal_hold',
                'status' => LedgerStatus::Pending,
                'reference' => $reference,
                'idempotency_key' => 'wd-hold-'.$reference,
                'related_type' => Withdrawal::class,
                'related_id' => $withdrawal->id,
                'description' => "حجز مبلغ لطلب السحب {$reference} ({$method->label()})",
                'created_at' => now(),
            ]);

            $this->audit->log('withdrawal.requested', $user, $withdrawal, [
                'amount_cents' => $amount->toCents(),
                'method' => $method->value,
                'requires_enhanced_review' => $requiresEnhancedReview,
            ]);

            return $withdrawal;
        });

        $this->notifier->notify(
            user: $user,
            category: 'withdrawal',
            title: 'تم استلام طلب السحب',
            body: "تم حجز {$withdrawal->formattedAmount()} وطلبك قيد المراجعة الآن ({$withdrawal->reference}).",
            url: route('wallet.index'),
            sendEmail: true,
        );

        return $withdrawal;
    }
}

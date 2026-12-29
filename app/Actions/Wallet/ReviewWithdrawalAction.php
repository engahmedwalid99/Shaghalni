<?php

namespace App\Actions\Wallet;

use App\Enums\LedgerDirection;
use App\Enums\LedgerStatus;
use App\Enums\LedgerType;
use App\Enums\WithdrawalStatus;
use App\Models\LedgerEntry;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Withdrawal;
use App\Services\AuditLogger;
use App\Services\Notifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReviewWithdrawalAction
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly Notifier $notifier,
    ) {}

    public function approve(Withdrawal $withdrawal, User $admin): Withdrawal
    {
        return DB::transaction(function () use ($withdrawal, $admin): Withdrawal {
            $locked = Withdrawal::query()->whereKey($withdrawal->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== WithdrawalStatus::PendingReview) {
                throw ValidationException::withMessages(['withdrawal' => 'لا يمكن الموافقة على هذا الطلب في حالته الحالية.']);
            }

            $locked->update([
                'status' => WithdrawalStatus::Approved,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            $this->audit->log('admin.withdrawal_approved', $admin, $locked);

            $this->notifier->notify(
                user: $locked->user,
                category: 'withdrawal',
                title: 'تمت الموافقة على طلب السحب',
                body: "تمت الموافقة على طلب السحب {$locked->reference} بمبلغ {$locked->formattedAmount()} وهو قيد التحويل.",
                url: route('wallet.index'),
                sendEmail: true,
            );

            return $locked;
        });
    }

    public function markTransferred(Withdrawal $withdrawal, User $admin, ?string $transferReference = null): Withdrawal
    {
        return DB::transaction(function () use ($withdrawal, $admin, $transferReference): Withdrawal {
            $locked = Withdrawal::query()->whereKey($withdrawal->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, [WithdrawalStatus::PendingReview, WithdrawalStatus::Approved], true)) {
                throw ValidationException::withMessages(['withdrawal' => 'هذا الطلب تمت معالجته مسبقًا.']);
            }

            $wallet = Wallet::query()->whereKey($locked->wallet_id)->lockForUpdate()->firstOrFail();

            if ($wallet->held_withdrawal_cents < $locked->amount_cents) {
                throw ValidationException::withMessages(['withdrawal' => 'المبلغ المحجوز غير متطابق في المحفظة.']);
            }

            $wallet->decrement('held_withdrawal_cents', $locked->amount_cents);
            $wallet->increment('total_withdrawn_cents', $locked->amount_cents);

            $locked->update([
                'status' => WithdrawalStatus::Transferred,
                'transfer_reference' => $transferReference ? mb_substr(trim($transferReference), 0, 190) : null,
                'reviewed_by' => $locked->reviewed_by ?? $admin->id,
                'reviewed_at' => $locked->reviewed_at ?? now(),
                'transferred_by' => $admin->id,
                'transferred_at' => now(),
            ]);

            LedgerEntry::query()->create([
                'user_id' => $locked->user_id,
                'wallet_id' => $wallet->id,
                'type' => LedgerType::Withdrawal,
                'direction' => LedgerDirection::Debit,
                'amount_cents' => $locked->amount_cents,
                'balance_bucket' => 'external',
                'status' => LedgerStatus::Posted,
                'reference' => $locked->reference,
                'idempotency_key' => 'wd-transferred-'.$locked->reference,
                'related_type' => Withdrawal::class,
                'related_id' => $locked->id,
                'description' => "إتمام تحويل طلب السحب {$locked->reference}",
                'created_at' => now(),
            ]);

            $this->audit->log('admin.withdrawal_transferred', $admin, $locked, [
                'transfer_reference' => $transferReference,
            ]);

            $this->notifier->notify(
                user: $locked->user,
                category: 'withdrawal',
                title: 'تم تحويل أرباحك بنجاح',
                body: "تم تحويل مبلغ {$locked->formattedAmount()} لطلب السحب {$locked->reference}.",
                url: route('wallet.index'),
                sendEmail: true,
            );

            return $locked;
        });
    }

    public function reject(Withdrawal $withdrawal, User $admin, string $reason): Withdrawal
    {
        return DB::transaction(function () use ($withdrawal, $admin, $reason): Withdrawal {
            $locked = Withdrawal::query()->whereKey($withdrawal->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, [WithdrawalStatus::PendingReview, WithdrawalStatus::Approved], true)) {
                throw ValidationException::withMessages(['withdrawal' => 'لا يمكن رفض هذا الطلب في حالته الحالية.']);
            }

            $wallet = Wallet::query()->whereKey($locked->wallet_id)->lockForUpdate()->firstOrFail();

            if ($wallet->held_withdrawal_cents < $locked->amount_cents) {
                throw ValidationException::withMessages(['withdrawal' => 'عدم اتساق في الرصيد المحجوز.']);
            }

            $wallet->decrement('held_withdrawal_cents', $locked->amount_cents);
            $wallet->increment('available_cents', $locked->amount_cents);

            $locked->update([
                'status' => WithdrawalStatus::Rejected,
                'rejection_reason' => trim($reason),
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            LedgerEntry::query()->create([
                'user_id' => $locked->user_id,
                'wallet_id' => $wallet->id,
                'type' => LedgerType::Refund,
                'direction' => LedgerDirection::Credit,
                'amount_cents' => $locked->amount_cents,
                'balance_bucket' => 'available',
                'status' => LedgerStatus::Reversed,
                'reference' => $locked->reference,
                'idempotency_key' => 'wd-rejected-refund-'.$locked->reference,
                'related_type' => Withdrawal::class,
                'related_id' => $locked->id,
                'description' => "إرجاع مبلغ طلب السحب المرفوض {$locked->reference} إلى الرصيد المتاح",
                'created_at' => now(),
            ]);

            $this->audit->log('admin.withdrawal_rejected', $admin, $locked, ['reason' => $reason]);

            $this->notifier->notify(
                user: $locked->user,
                category: 'withdrawal',
                title: 'تم رفض طلب السحب وإرجاع الرصيد',
                body: "رُفض طلب السحب {$locked->reference}. السبب: {$reason}. وأُعيد المبلغ {$locked->formattedAmount()} إلى رصيدك المتاح.",
                url: route('wallet.index'),
                sendEmail: true,
            );

            return $locked;
        });
    }
}

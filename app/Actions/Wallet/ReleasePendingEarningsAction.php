<?php

namespace App\Actions\Wallet;

use App\Enums\LedgerDirection;
use App\Enums\LedgerStatus;
use App\Enums\LedgerType;
use App\Models\Deal;
use App\Models\LedgerEntry;
use App\Models\User;
use App\Models\Wallet;
use App\Services\AuditLogger;
use App\Services\Notifier;
use App\ValueObjects\Money;
use Illuminate\Support\Facades\DB;

class ReleasePendingEarningsAction
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly Notifier $notifier,
    ) {}

    public function execute(): int
    {
        $dueEntries = LedgerEntry::query()
            ->where('type', LedgerType::Earning)
            ->where('balance_bucket', 'pending')
            ->where('status', LedgerStatus::Pending)
            ->whereNotNull('available_at')
            ->where('available_at', '<=', now())
            ->whereNotIn('id', function ($sub): void {
                $sub->select('reversal_of_id')
                    ->from('ledger_entries')
                    ->where('status', LedgerStatus::Released->value)
                    ->whereNotNull('reversal_of_id');
            })
            ->orderBy('id')
            ->limit(200)
            ->get();

        $releasedCount = 0;

        foreach ($dueEntries as $entry) {
            $releaseKey = 'release-earning-'.$entry->id;

            $released = DB::transaction(function () use ($entry, $releaseKey): bool {
                $alreadyReleased = LedgerEntry::query()
                    ->where('idempotency_key', $releaseKey)
                    ->exists();

                if ($alreadyReleased) {
                    return false;
                }

                $wallet = Wallet::query()->whereKey($entry->wallet_id)->lockForUpdate()->first();

                if (! $wallet || $wallet->pending_cents < $entry->amount_cents) {
                    return false;
                }

                $wallet->decrement('pending_cents', $entry->amount_cents);
                $wallet->increment('available_cents', $entry->amount_cents);

                LedgerEntry::query()->create([
                    'user_id' => $entry->user_id,
                    'wallet_id' => $wallet->id,
                    'type' => LedgerType::Earning,
                    'direction' => LedgerDirection::Credit,
                    'amount_cents' => $entry->amount_cents,
                    'balance_bucket' => 'available',
                    'status' => LedgerStatus::Released,
                    'reference' => $entry->reference,
                    'idempotency_key' => $releaseKey,
                    'related_type' => $entry->related_type,
                    'related_id' => $entry->related_id,
                    'reversal_of_id' => $entry->id,
                    'released_at' => now(),
                    'description' => "تحرير أرباح معلّقة إلى الرصيد المتاح ({$entry->reference})",
                    'created_at' => now(),
                ]);

                if ($entry->related_type === Deal::class && $entry->related_id) {
                    Deal::query()->whereKey($entry->related_id)->update([
                        'earnings_released_at' => now(),
                    ]);
                }

                $user = User::query()->find($entry->user_id);
                $this->audit->log('wallet.earnings_released', null, $wallet, [
                    'ledger_entry_id' => $entry->id,
                    'amount_cents' => $entry->amount_cents,
                ]);

                if ($user) {
                    $this->notifier->notify(
                        user: $user,
                        category: 'earnings',
                        title: 'أصبحت أرباحك متاحة للسحب',
                        body: 'تم تحرير مبلغ '.Money::formatUsdCents($entry->amount_cents).' من الرصيد المعلّق إلى رصيدك القابل للسحب.',
                        url: route('wallet.index'),
                        sendEmail: true,
                    );
                }

                return true;
            });

            if ($released) {
                $releasedCount++;
            }
        }

        return $releasedCount;
    }
}

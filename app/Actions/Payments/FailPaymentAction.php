<?php

namespace App\Actions\Payments;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\AuditLogger;
use App\Services\Notifier;
use Illuminate\Support\Facades\DB;

class FailPaymentAction
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly Notifier $notifier,
    ) {}

    public function execute(Payment $payment, string $reason): Payment
    {
        $updated = DB::transaction(function () use ($payment, $reason): ?Payment {
            $locked = Payment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === PaymentStatus::Paid || $locked->status === PaymentStatus::Refunded) {
                return null;
            }

            if ($locked->status === PaymentStatus::Failed) {
                return $locked;
            }

            $locked->update([
                'status' => PaymentStatus::Failed,
                'failure_reason' => mb_substr($reason, 0, 500),
            ]);

            $this->audit->log('payment.failed', $locked->user, $locked, [
                'reason' => mb_substr($reason, 0, 200),
            ]);

            return $locked;
        });

        if ($updated && $updated->wasChanged('status')) {
            $this->notifier->notify(
                user: $updated->user,
                category: 'payment',
                title: 'لم تكتمل عملية الدفع',
                body: "تعذّر إتمام الدفع ({$updated->reference}): {$reason}. لم تتغير حالة مشروعك ويمكنك المحاولة مجددًا.",
                url: route('payments.result', $updated),
                sendEmail: false,
            );
        }

        return $updated ?? $payment->fresh() ?? $payment;
    }
}

<?php

namespace App\Jobs;

use App\Actions\Payments\FailPaymentAction;
use App\Actions\Payments\SettlePaymentAction;
use App\Enums\PaymentEventStatus;
use App\Enums\PaymentGateway;
use App\Models\Payment;
use App\Models\PaymentEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class ProcessPaymentEventJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [10, 30, 60, 180];

    public function __construct(
        public readonly int $paymentEventId,
    ) {
        $this->onQueue((string) config('shagalni.queues.payments', 'payments'));
    }

    public function handle(SettlePaymentAction $settle, FailPaymentAction $fail): void
    {
        $event = PaymentEvent::query()->find($this->paymentEventId);

        if (! $event || $event->status === PaymentEventStatus::Processed || $event->status === PaymentEventStatus::Ignored) {
            return;
        }

        if (! $event->signature_valid) {
            $event->update([
                'status' => PaymentEventStatus::Ignored,
                'error_message' => 'Invalid signature',
                'processed_at' => now(),
            ]);

            return;
        }

        $event->update(['status' => PaymentEventStatus::Processing]);

        try {
            $payload = (array) ($event->payload ?? []);

            if ($event->gateway === PaymentGateway::Paymob) {
                $this->processPaymob($event, $payload, $settle, $fail);
            } elseif ($event->gateway === PaymentGateway::PayPal) {
                $this->processPayPal($event, $payload, $settle, $fail);
            }

            $event->update([
                'status' => PaymentEventStatus::Processed,
                'processed_at' => now(),
            ]);
        } catch (Throwable $exception) {
            $event->update([
                'status' => PaymentEventStatus::Failed,
                'error_message' => mb_substr($exception->getMessage(), 0, 500),
            ]);

            throw $exception;
        }
    }

    private function processPaymob(PaymentEvent $event, array $payload, SettlePaymentAction $settle, FailPaymentAction $fail): void
    {
        $obj = (array) ($payload['obj'] ?? $payload);
        $reference = (string) ($obj['order']['merchant_order_id'] ?? $obj['merchant_order_id'] ?? $obj['special_reference'] ?? '');
        $orderId = (string) ($obj['order']['id'] ?? $obj['order'] ?? '');

        $payment = Payment::query()
            ->where('gateway', PaymentGateway::Paymob)
            ->when($reference !== '', fn ($q) => $q->where('reference', $reference))
            ->when($reference === '' && $orderId !== '', fn ($q) => $q->where('gateway_order_id', $orderId))
            ->first();

        if (! $payment) {
            $event->update(['error_message' => 'Payment not matched']);

            return;
        }

        $event->update(['payment_id' => $payment->id]);

        $amountMinor = (int) ($obj['amount_cents'] ?? 0);
        $currency = strtoupper((string) ($obj['currency'] ?? ''));

        if ($amountMinor !== $payment->amount_charged_minor || $currency !== $payment->currency_charged) {
            $event->update(['error_message' => 'Amount or currency mismatch']);

            return;
        }

        $success = filter_var($obj['success'] ?? false, FILTER_VALIDATE_BOOL);
        $pending = filter_var($obj['pending'] ?? false, FILTER_VALIDATE_BOOL);
        $transactionId = isset($obj['id']) ? (string) $obj['id'] : null;

        if ($success && ! $pending) {
            $settle->execute($payment, $transactionId, ['webhook_event_id' => $event->id]);

            return;
        }

        if (! $success && ! $pending) {
            $fail->execute($payment, 'تم رفض أو إلغاء العملية لدى Paymob.');
        }
    }

    private function processPayPal(PaymentEvent $event, array $payload, SettlePaymentAction $settle, FailPaymentAction $fail): void
    {
        $resource = (array) ($payload['resource'] ?? []);
        $reference = (string) ($resource['custom_id'] ?? $resource['invoice_id'] ?? '');
        $orderId = (string) ($resource['supplementary_data']['related_ids']['order_id'] ?? $resource['id'] ?? '');

        $payment = Payment::query()
            ->where('gateway', PaymentGateway::PayPal)
            ->when($reference !== '', fn ($q) => $q->where('reference', $reference))
            ->when($reference === '' && $orderId !== '', fn ($q) => $q->where('gateway_order_id', $orderId))
            ->first();

        if (! $payment) {
            $event->update(['error_message' => 'Payment not matched']);

            return;
        }

        $event->update(['payment_id' => $payment->id]);

        if ($event->event_type === 'PAYMENT.CAPTURE.COMPLETED') {
            $amountStr = (string) ($resource['amount']['value'] ?? '0');
            $currency = strtoupper((string) ($resource['amount']['currency_code'] ?? ''));
            $receivedCents = (int) round(((float) $amountStr) * 100);

            if ($currency !== 'USD' || $receivedCents !== $payment->amount_usd_cents) {
                $event->update(['error_message' => 'Amount or currency mismatch']);

                return;
            }

            $settle->execute($payment, (string) ($resource['id'] ?? $orderId), ['webhook_event_id' => $event->id]);

            return;
        }

        if (in_array($event->event_type, ['PAYMENT.CAPTURE.DENIED', 'CHECKOUT.ORDER.DECLINED'], true)) {
            $fail->execute($payment, 'تم رفض عملية الدفع من قِبل PayPal.');
        }
    }
}

<?php

namespace App\Actions\Payments;

use App\Enums\PaymentGateway;
use App\Enums\PaymentPurpose;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\User;
use App\Services\PaymentGateways\PaymobGateway;
use App\Services\PaymentGateways\PayPalGateway;
use App\Services\SettingsService;
use App\ValueObjects\Money;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StartWalletTopupAction
{
    public function __construct(
        private readonly SettingsService $settings,
        private readonly PaymobGateway $paymob,
        private readonly PayPalGateway $paypal,
    ) {}

    public function execute(User $user, string $amountDollars, PaymentGateway $gateway, ?string $idempotencyKey = null): array
    {
        if ($gateway === PaymentGateway::Wallet) {
            throw ValidationException::withMessages([
                'gateway' => 'يرجى اختيار بوابة دفع خارجية لشحن الرصيد.',
            ]);
        }

        if ($idempotencyKey !== null && $idempotencyKey !== '') {
            $existing = Payment::query()
                ->where('idempotency_key', $idempotencyKey)
                ->where('user_id', $user->id)
                ->first();

            if ($existing) {
                return [
                    'payment' => $existing,
                    'redirect_url' => $existing->status === PaymentStatus::Paid
                        ? route('payments.result', $existing)
                        : ($existing->checkout_url ?? route('payments.result', $existing)),
                ];
            }
        }

        $amountUsd = Money::fromDecimalString($amountDollars, 'USD');
        $reference = 'SHG-TOP-'.strtoupper(Str::random(12));

        if ($gateway === PaymentGateway::Paymob) {
            $rate = $this->settings->egpRatePiasters();
            $chargedMinor = $amountUsd->toEgpPiasters($rate);
            $currency = 'EGP';
        } else {
            $rate = null;
            $chargedMinor = $amountUsd->toCents();
            $currency = 'USD';
        }

        $payment = Payment::query()->create([
            'user_id' => $user->id,
            'purpose' => PaymentPurpose::WalletTopup,
            'gateway' => $gateway,
            'reference' => $reference,
            'idempotency_key' => $idempotencyKey ?: $reference,
            'amount_usd_cents' => $amountUsd->toCents(),
            'currency_charged' => $currency,
            'exchange_rate_piasters' => $rate,
            'amount_charged_minor' => $chargedMinor,
            'status' => PaymentStatus::Pending,
        ]);

        $checkout = $gateway === PaymentGateway::Paymob
            ? $this->paymob->createCheckout($payment, $user, 'شحن محفظة شغلني')
            : $this->paypal->createCheckout($payment, $user, 'شحن محفظة شغلني');

        $payment->update([
            'checkout_url' => $checkout['checkout_url'],
            'gateway_order_id' => $checkout['gateway_order_id'],
        ]);

        return [
            'payment' => $payment,
            'redirect_url' => $checkout['checkout_url'],
        ];
    }
}

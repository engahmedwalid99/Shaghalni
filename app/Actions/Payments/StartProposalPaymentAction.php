<?php

namespace App\Actions\Payments;

use App\Actions\Wallet\EnsureWalletAction;
use App\Enums\LedgerDirection;
use App\Enums\LedgerStatus;
use App\Enums\LedgerType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentPurpose;
use App\Enums\PaymentStatus;
use App\Enums\ProjectStatus;
use App\Models\LedgerEntry;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;
use App\Services\PaymentGateways\PaymobGateway;
use App\Services\PaymentGateways\PayPalGateway;
use App\Services\SettingsService;
use App\ValueObjects\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StartProposalPaymentAction
{
    public function __construct(
        private readonly SettingsService $settings,
        private readonly PaymobGateway $paymob,
        private readonly PayPalGateway $paypal,
        private readonly EnsureWalletAction $wallets,
        private readonly SettlePaymentAction $settle,
    ) {}

    public function execute(Proposal $proposal, User $client, PaymentGateway $gateway, ?string $idempotencyKey = null): array
    {
        $existingKey = $idempotencyKey ? trim($idempotencyKey) : null;

        if ($existingKey !== null && $existingKey !== '') {
            $existing = Payment::query()
                ->where('idempotency_key', $existingKey)
                ->where('user_id', $client->id)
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

        $payment = DB::transaction(function () use ($proposal, $client, $gateway, $existingKey): Payment {
            $project = Project::query()->whereKey($proposal->project_id)->lockForUpdate()->firstOrFail();

            if ($project->client_id !== $client->id) {
                abort(403);
            }

            if ($project->status !== ProjectStatus::Open || $project->accepted_proposal_id !== null) {
                throw ValidationException::withMessages([
                    'gateway' => 'هذا المشروع لم يعد متاحًا لقبول عرض جديد.',
                ]);
            }

            $lockedProposal = Proposal::query()->whereKey($proposal->id)->lockForUpdate()->firstOrFail();

            if ($lockedProposal->project_id !== $project->id) {
                abort(404);
            }

            $amountUsd = Money::fromCents($lockedProposal->amount_cents, 'USD');
            $reference = 'SHG-ESC-'.strtoupper(Str::random(12));

            if ($gateway === PaymentGateway::Paymob) {
                $rate = $this->settings->egpRatePiasters();
                $chargedMinor = $amountUsd->toEgpPiasters($rate);
                $currency = 'EGP';
            } else {
                $rate = null;
                $chargedMinor = $amountUsd->toCents();
                $currency = 'USD';
            }

            if ($gateway === PaymentGateway::Wallet) {
                $wallet = $this->wallets->lockForUser($client);

                if ($wallet->available_cents < $amountUsd->toCents()) {
                    throw ValidationException::withMessages([
                        'gateway' => 'رصيد المحفظة غير كافٍ لإتمام هذه الصفقة. يمكنك الشحن أو اختيار بوابة دفع.',
                    ]);
                }

                $payment = Payment::query()->create([
                    'user_id' => $client->id,
                    'purpose' => PaymentPurpose::ProposalEscrow,
                    'project_id' => $project->id,
                    'proposal_id' => $lockedProposal->id,
                    'gateway' => PaymentGateway::Wallet,
                    'reference' => $reference,
                    'idempotency_key' => $existingKey ?: $reference,
                    'amount_usd_cents' => $amountUsd->toCents(),
                    'currency_charged' => 'USD',
                    'exchange_rate_piasters' => null,
                    'amount_charged_minor' => $amountUsd->toCents(),
                    'status' => PaymentStatus::Pending,
                ]);

                $wallet->decrement('available_cents', $amountUsd->toCents());

                LedgerEntry::query()->create([
                    'user_id' => $client->id,
                    'wallet_id' => $wallet->id,
                    'type' => LedgerType::Payment,
                    'direction' => LedgerDirection::Debit,
                    'amount_cents' => $amountUsd->toCents(),
                    'balance_bucket' => 'available',
                    'status' => LedgerStatus::Posted,
                    'reference' => $payment->reference,
                    'idempotency_key' => 'wallet-escrow-'.$payment->reference,
                    'related_type' => Payment::class,
                    'related_id' => $payment->id,
                    'description' => "دفع صفقة من المحفظة للمشروع: {$project->title}",
                    'created_at' => now(),
                ]);

                return $payment;
            }

            return Payment::query()->create([
                'user_id' => $client->id,
                'purpose' => PaymentPurpose::ProposalEscrow,
                'project_id' => $project->id,
                'proposal_id' => $lockedProposal->id,
                'gateway' => $gateway,
                'reference' => $reference,
                'idempotency_key' => $existingKey ?: $reference,
                'amount_usd_cents' => $amountUsd->toCents(),
                'currency_charged' => $currency,
                'exchange_rate_piasters' => $rate,
                'amount_charged_minor' => $chargedMinor,
                'status' => PaymentStatus::Pending,
            ]);
        });

        if ($gateway === PaymentGateway::Wallet) {
            $settled = $this->settle->execute($payment, 'WALLET-'.$payment->reference);

            return [
                'payment' => $settled,
                'redirect_url' => route('payments.result', $settled),
            ];
        }

        $description = 'صفقة شغلني — '.$proposal->project->title;
        $checkout = $gateway === PaymentGateway::Paymob
            ? $this->paymob->createCheckout($payment, $client, $description)
            : $this->paypal->createCheckout($payment, $client, $description);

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

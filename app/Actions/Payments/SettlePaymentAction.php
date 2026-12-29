<?php

namespace App\Actions\Payments;

use App\Actions\Wallet\EnsureWalletAction;
use App\Enums\DealStatus;
use App\Enums\LedgerDirection;
use App\Enums\LedgerStatus;
use App\Enums\LedgerType;
use App\Enums\MessageType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentPurpose;
use App\Enums\PaymentStatus;
use App\Enums\ProjectStatus;
use App\Enums\ProposalStatus;
use App\Models\Conversation;
use App\Models\Deal;
use App\Models\LedgerEntry;
use App\Models\Message;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\CacheInvalidator;
use App\Services\Notifier;
use Illuminate\Support\Facades\DB;

class SettlePaymentAction
{
    public function __construct(
        private readonly EnsureWalletAction $wallets,
        private readonly AuditLogger $audit,
        private readonly CacheInvalidator $cache,
        private readonly Notifier $notifier,
    ) {}

    public function execute(Payment $payment, ?string $gatewayTransactionId = null, array $meta = []): Payment
    {
        $outcome = DB::transaction(function () use ($payment, $gatewayTransactionId, $meta): array {
            $lockedPayment = Payment::query()
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->status === PaymentStatus::Paid) {
                return [
                    'payment' => $lockedPayment,
                    'newly_paid' => false,
                    'refunded_duplicate' => false,
                    'deal' => Deal::query()->where('payment_id', $lockedPayment->id)->first(),
                ];
            }

            if ($lockedPayment->status === PaymentStatus::Refunded) {
                return [
                    'payment' => $lockedPayment,
                    'newly_paid' => false,
                    'refunded_duplicate' => true,
                    'deal' => null,
                ];
            }

            $payer = User::query()->findOrFail($lockedPayment->user_id);
            $wallet = $this->wallets->lockForUser($payer);

            if ($lockedPayment->purpose === PaymentPurpose::WalletTopup) {
                $lockedPayment->update([
                    'status' => PaymentStatus::Paid,
                    'gateway_transaction_id' => $gatewayTransactionId ?? $lockedPayment->gateway_transaction_id,
                    'paid_at' => now(),
                    'metadata' => array_merge($lockedPayment->metadata ?? [], $meta),
                ]);

                $wallet->increment('available_cents', $lockedPayment->amount_usd_cents);
                $wallet->increment('total_deposited_cents', $lockedPayment->amount_usd_cents);

                LedgerEntry::query()->create([
                    'user_id' => $payer->id,
                    'wallet_id' => $wallet->id,
                    'type' => LedgerType::Deposit,
                    'direction' => LedgerDirection::Credit,
                    'amount_cents' => $lockedPayment->amount_usd_cents,
                    'balance_bucket' => 'available',
                    'status' => LedgerStatus::Posted,
                    'reference' => $lockedPayment->reference,
                    'idempotency_key' => 'deposit-'.$lockedPayment->reference,
                    'related_type' => Payment::class,
                    'related_id' => $lockedPayment->id,
                    'description' => 'شحن رصيد المحفظة عبر '.$lockedPayment->gateway->label(),
                    'created_at' => now(),
                ]);

                $this->audit->log('payment.topup_settled', $payer, $lockedPayment, [
                    'amount_usd_cents' => $lockedPayment->amount_usd_cents,
                    'gateway' => $lockedPayment->gateway->value,
                ]);

                return [
                    'payment' => $lockedPayment,
                    'newly_paid' => true,
                    'refunded_duplicate' => false,
                    'deal' => null,
                ];
            }

            $project = Project::query()
                ->whereKey($lockedPayment->project_id)
                ->lockForUpdate()
                ->firstOrFail();

            $proposal = Proposal::query()
                ->whereKey($lockedPayment->proposal_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($project->accepted_proposal_id !== null || $project->status !== ProjectStatus::Open) {
                $lockedPayment->update([
                    'status' => PaymentStatus::Refunded,
                    'gateway_transaction_id' => $gatewayTransactionId ?? $lockedPayment->gateway_transaction_id,
                    'paid_at' => now(),
                    'failure_reason' => 'تم قبول عرض آخر لنفس المشروع قبل تأكيد هذه الدفعة؛ أُعيد المبلغ لرصيد المحفظة.',
                ]);

                $wallet->increment('available_cents', $lockedPayment->amount_usd_cents);

                LedgerEntry::query()->create([
                    'user_id' => $payer->id,
                    'wallet_id' => $wallet->id,
                    'type' => LedgerType::Refund,
                    'direction' => LedgerDirection::Credit,
                    'amount_cents' => $lockedPayment->amount_usd_cents,
                    'balance_bucket' => 'available',
                    'status' => LedgerStatus::Posted,
                    'reference' => $lockedPayment->reference,
                    'idempotency_key' => 'duplicate-project-refund-'.$lockedPayment->reference,
                    'related_type' => Payment::class,
                    'related_id' => $lockedPayment->id,
                    'description' => 'استرداد دفعة متأخرة إلى المحفظة لقبول عرض آخر مسبقًا',
                    'created_at' => now(),
                ]);

                $this->audit->log('payment.duplicate_race_refunded', $payer, $lockedPayment, [
                    'project_id' => $project->id,
                    'proposal_id' => $proposal->id,
                ]);

                return [
                    'payment' => $lockedPayment,
                    'newly_paid' => false,
                    'refunded_duplicate' => true,
                    'deal' => null,
                ];
            }

            $lockedPayment->update([
                'status' => PaymentStatus::Paid,
                'gateway_transaction_id' => $gatewayTransactionId ?? $lockedPayment->gateway_transaction_id,
                'paid_at' => now(),
                'metadata' => array_merge($lockedPayment->metadata ?? [], $meta),
            ]);

            $proposal->update([
                'status' => ProposalStatus::Accepted,
                'accepted_at' => now(),
                'client_responded_at' => $proposal->client_responded_at ?? now(),
            ]);

            $project->update([
                'status' => ProjectStatus::InProgress,
                'accepted_proposal_id' => $proposal->id,
            ]);

            $deal = Deal::query()->create([
                'project_id' => $project->id,
                'proposal_id' => $proposal->id,
                'payment_id' => $lockedPayment->id,
                'client_id' => $project->client_id,
                'freelancer_id' => $proposal->freelancer_id,
                'gross_amount_cents' => $proposal->amount_cents,
                'commission_rate_bps' => $proposal->commission_rate_bps,
                'commission_cents' => $proposal->commission_cents,
                'net_amount_cents' => $proposal->net_amount_cents,
                'status' => DealStatus::Active,
            ]);

            $conversation = Conversation::query()->create([
                'deal_id' => $deal->id,
                'client_id' => $project->client_id,
                'freelancer_id' => $proposal->freelancer_id,
            ]);

            $systemMessage = Message::query()->create([
                'conversation_id' => $conversation->id,
                'sender_id' => null,
                'type' => MessageType::System,
                'system_event' => 'deal_opened',
                'body' => "تم تأكيد الدفع واحتجاز مبلغ {$deal->formattedGrossAmount()} بأمان لدى منصة شغلني. بدأت الصفقة الآن!",
                'delivered_at' => now(),
            ]);

            $conversation->update([
                'last_message_id' => $systemMessage->id,
                'last_message_at' => now(),
            ]);

            if ($lockedPayment->gateway !== PaymentGateway::Wallet) {
                LedgerEntry::query()->create([
                    'user_id' => $payer->id,
                    'wallet_id' => $wallet->id,
                    'type' => LedgerType::Payment,
                    'direction' => LedgerDirection::Debit,
                    'amount_cents' => $lockedPayment->amount_usd_cents,
                    'balance_bucket' => 'escrow',
                    'status' => LedgerStatus::Posted,
                    'reference' => $lockedPayment->reference,
                    'idempotency_key' => 'escrow-payment-'.$lockedPayment->reference,
                    'related_type' => Deal::class,
                    'related_id' => $deal->id,
                    'description' => "دفع واحتجاز مبلغ الصفقة للمشروع: {$project->title}",
                    'created_at' => now(),
                ]);
            }

            $this->audit->log('payment.escrow_settled', $payer, $deal, [
                'payment_id' => $lockedPayment->id,
                'gateway' => $lockedPayment->gateway->value,
                'gross_cents' => $deal->gross_amount_cents,
                'commission_cents' => $deal->commission_cents,
                'net_cents' => $deal->net_amount_cents,
            ]);

            return [
                'payment' => $lockedPayment,
                'newly_paid' => true,
                'refunded_duplicate' => false,
                'deal' => $deal->load('conversation', 'project', 'freelancer', 'client'),
            ];
        });

        $settledPayment = $outcome['payment'];

        if ($outcome['newly_paid']) {
            $this->cache->invalidateProjects();

            if ($settledPayment->purpose === PaymentPurpose::WalletTopup) {
                $this->notifier->notify(
                    user: $settledPayment->user,
                    category: 'payment',
                    title: 'تم شحن محفظتك بنجاح',
                    body: "أُضيف مبلغ {$settledPayment->formattedUsdAmount()} إلى رصيدك المتاح.",
                    url: route('wallet.index'),
                    sendEmail: true,
                );
            } elseif ($outcome['deal'] instanceof Deal) {
                $deal = $outcome['deal'];
                $convUrl = route('messages.show', $deal->conversation);

                $this->notifier->notify(
                    user: $deal->client,
                    category: 'payment',
                    title: 'تم الدفع وفتح الصفقة بنجاح',
                    body: "تم احتجاز {$deal->formattedGrossAmount()} لمشروع «{$deal->project->title}» وفتح محادثة الصفقة.",
                    url: $convUrl,
                    sendEmail: true,
                );

                $this->notifier->notify(
                    user: $deal->freelancer,
                    category: 'proposal_decision',
                    title: 'مبروك! تم قبول عرضك وتمويل الصفقة',
                    body: "قَبِل العميل عرضك على مشروع «{$deal->project->title}» واحتُجز المبلغ {$deal->formattedGrossAmount()} في الضمان.",
                    url: $convUrl,
                    sendEmail: true,
                );
            }
        } elseif ($outcome['refunded_duplicate']) {
            $this->notifier->notify(
                user: $settledPayment->user,
                category: 'payment',
                title: 'تم استرداد دفعة متأخرة إلى محفظتك',
                body: "نظرًا لقبول عرض آخر لنفس المشروع مسبقًا، أُعيد مبلغ {$settledPayment->formattedUsdAmount()} إلى رصيدك داخل المنصة.",
                url: route('wallet.index'),
                sendEmail: true,
            );
        }

        return $settledPayment;
    }
}

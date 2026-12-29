<?php

use App\Actions\Deals\ManageDealAction;
use App\Actions\Payments\SettlePaymentAction;
use App\Actions\Payments\StartProposalPaymentAction;
use App\Actions\Wallet\ReleasePendingEarningsAction;
use App\Actions\Wallet\RequestWithdrawalAction;
use App\Actions\Wallet\ReviewWithdrawalAction;
use App\Enums\DealStatus;
use App\Enums\PaymentGateway;
use App\Enums\PaymentPurpose;
use App\Enums\PaymentStatus;
use App\Enums\ProjectStatus;
use App\Enums\ProposalStatus;
use App\Enums\WithdrawalMethod;
use App\Enums\WithdrawalStatus;
use App\Models\Conversation;
use App\Models\Deal;
use App\Models\LedgerEntry;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Validation\ValidationException;

function makeHmacPayload(array $obj, string $secret): string
{
    $fields = [
        'amount_cents', 'created_at', 'currency', 'error_occured',
        'has_parent_transaction', 'id', 'integration_id', 'is_3d_secure',
        'is_auth', 'is_capture', 'is_refunded', 'is_standalone_payment',
        'is_voided', 'order', 'owner', 'pending',
        'source_data.pan', 'source_data.sub_type', 'source_data.type', 'success',
    ];

    $concat = '';

    foreach ($fields as $field) {
        if ($field === 'order') {
            $value = is_array($obj['order'] ?? null) ? ($obj['order']['id'] ?? '') : ($obj['order'] ?? '');
        } elseif (str_contains($field, '.')) {
            [$a, $b] = explode('.', $field);
            $value = $obj[$a][$b] ?? '';
        } else {
            $value = $obj[$field] ?? '';
        }

        if (is_bool($value)) {
            $value = $value ? 'true' : 'false';
        }

        $concat .= (string) $value;
    }

    return hash_hmac('sha512', $concat, $secret);
}

it('settles paymob webhook idempotently with HMAC-SHA512 and rejects forged signatures', function (): void {
    config()->set('shagalni.payments.paymob.hmac_secret', 'test-hmac-secret-123');

    $client = User::factory()->client()->create();
    $freelancer = User::factory()->freelancer()->create();
    Wallet::query()->create(['user_id' => $client->id]);
    Wallet::query()->create(['user_id' => $freelancer->id]);

    $project = Project::factory()->create(['client_id' => $client->id, 'status' => ProjectStatus::Open]);
    $proposal = Proposal::query()->create([
        'project_id' => $project->id,
        'freelancer_id' => $freelancer->id,
        'amount_cents' => 20000,
        'commission_rate_bps' => 1000,
        'commission_cents' => 2000,
        'net_amount_cents' => 18000,
        'duration_days' => 10,
        'cover_letter' => 'تفاصيل عرض احترافية لتنفيذ المشروع بدقة.',
        'status' => ProposalStatus::Rejected,
        'editable_until' => now()->addMinutes(15),
    ]);

    $payment = Payment::query()->create([
        'user_id' => $client->id,
        'purpose' => PaymentPurpose::ProposalEscrow,
        'project_id' => $project->id,
        'proposal_id' => $proposal->id,
        'gateway' => PaymentGateway::Paymob,
        'reference' => 'SHG-TEST-001',
        'amount_usd_cents' => 20000,
        'currency_charged' => 'EGP',
        'exchange_rate_piasters' => 5000,
        'amount_charged_minor' => 1000000,
        'status' => PaymentStatus::Pending,
    ]);

    $obj = [
        'amount_cents' => 1000000,
        'created_at' => '2026-01-01T12:00:00Z',
        'currency' => 'EGP',
        'error_occured' => false,
        'has_parent_transaction' => false,
        'id' => 999001,
        'integration_id' => 12345,
        'is_3d_secure' => true,
        'is_auth' => false,
        'is_capture' => false,
        'is_refunded' => false,
        'is_standalone_payment' => true,
        'is_voided' => false,
        'order' => ['id' => 555, 'merchant_order_id' => 'SHG-TEST-001'],
        'owner' => 1,
        'pending' => false,
        'source_data' => ['pan' => '4242', 'sub_type' => 'Visa', 'type' => 'card'],
        'success' => true,
    ];

    $this->postJson(route('webhooks.paymob').'?hmac=invalid', ['type' => 'TRANSACTION', 'obj' => $obj])->assertUnauthorized();
    expect($payment->fresh()->status)->toBe(PaymentStatus::Pending);

    $validHmac = makeHmacPayload($obj, 'test-hmac-secret-123');
    $this->postJson(route('webhooks.paymob').'?hmac='.$validHmac, ['type' => 'TRANSACTION', 'obj' => $obj])->assertOk();
    $this->postJson(route('webhooks.paymob').'?hmac='.$validHmac, ['type' => 'TRANSACTION', 'obj' => $obj])->assertOk();

    expect($payment->fresh()->status)->toBe(PaymentStatus::Paid)
        ->and($proposal->fresh()->status)->toBe(ProposalStatus::Accepted)
        ->and($project->fresh()->status)->toBe(ProjectStatus::InProgress)
        ->and(Deal::query()->count())->toBe(1)
        ->and(Conversation::query()->count())->toBe(1);
});

it('prevents double-accept race conditions by refunding the second payment to client wallet', function (): void {
    $client = User::factory()->client()->create();
    $f1 = User::factory()->freelancer()->create();
    $f2 = User::factory()->freelancer()->create();
    $clientWallet = Wallet::query()->create(['user_id' => $client->id]);
    Wallet::query()->create(['user_id' => $f1->id]);
    Wallet::query()->create(['user_id' => $f2->id]);

    $project = Project::factory()->create(['client_id' => $client->id, 'status' => ProjectStatus::Open]);

    $p1 = Proposal::query()->create([
        'project_id' => $project->id, 'freelancer_id' => $f1->id,
        'amount_cents' => 10000, 'commission_rate_bps' => 1000, 'commission_cents' => 1000, 'net_amount_cents' => 9000,
        'duration_days' => 5, 'cover_letter' => 'عرض المستقل الأول للتنفيذ.', 'status' => ProposalStatus::Pending, 'editable_until' => now()->addMinutes(15),
    ]);
    $p2 = Proposal::query()->create([
        'project_id' => $project->id, 'freelancer_id' => $f2->id,
        'amount_cents' => 12000, 'commission_rate_bps' => 1000, 'commission_cents' => 1200, 'net_amount_cents' => 10800,
        'duration_days' => 6, 'cover_letter' => 'عرض المستقل الثاني للتنفيذ.', 'status' => ProposalStatus::Pending, 'editable_until' => now()->addMinutes(15),
    ]);

    $pay1 = Payment::query()->create([
        'user_id' => $client->id, 'purpose' => PaymentPurpose::ProposalEscrow, 'project_id' => $project->id, 'proposal_id' => $p1->id,
        'gateway' => PaymentGateway::PayPal, 'reference' => 'RACE-1', 'amount_usd_cents' => 10000, 'currency_charged' => 'USD', 'amount_charged_minor' => 10000, 'status' => PaymentStatus::Pending,
    ]);
    $pay2 = Payment::query()->create([
        'user_id' => $client->id, 'purpose' => PaymentPurpose::ProposalEscrow, 'project_id' => $project->id, 'proposal_id' => $p2->id,
        'gateway' => PaymentGateway::PayPal, 'reference' => 'RACE-2', 'amount_usd_cents' => 12000, 'currency_charged' => 'USD', 'amount_charged_minor' => 12000, 'status' => PaymentStatus::Pending,
    ]);

    $settle = app(SettlePaymentAction::class);
    $settle->execute($pay1, 'TXN-1');
    $settle->execute($pay2, 'TXN-2');

    expect(Deal::query()->count())->toBe(1)
        ->and($project->fresh()->accepted_proposal_id)->toBe($p1->id)
        ->and($pay2->fresh()->status)->toBe(PaymentStatus::Refunded)
        ->and($clientWallet->fresh()->available_cents)->toBe(12000);
});

it('enforces append-only ledger, pending earnings release, and withdrawal cooldown/KYC/limits', function (): void {
    $client = User::factory()->client()->create();
    $freelancer = User::factory()->freelancer()->verified()->create();
    $admin = User::factory()->admin(['*'])->create();
    Wallet::query()->create(['user_id' => $client->id, 'available_cents' => 100000]);
    $fWallet = Wallet::query()->create(['user_id' => $freelancer->id]);

    $project = Project::factory()->create(['client_id' => $client->id, 'status' => ProjectStatus::Open]);
    $proposal = Proposal::query()->create([
        'project_id' => $project->id, 'freelancer_id' => $freelancer->id,
        'amount_cents' => 80000, 'commission_rate_bps' => 1000, 'commission_cents' => 8000, 'net_amount_cents' => 72000,
        'duration_days' => 12, 'cover_letter' => 'تنفيذ كامل ومتقن للمشروع.', 'status' => ProposalStatus::Pending, 'editable_until' => now()->addMinutes(15),
    ]);

    app(StartProposalPaymentAction::class)->execute($proposal, $client, PaymentGateway::Wallet, 'IDEMP-W-1');
    $deal = Deal::query()->firstOrFail();

    $entry = LedgerEntry::query()->firstOrFail();
    expect(fn () => $entry->update(['amount_cents' => 1]))->toThrow(LogicException::class);
    expect(fn () => $entry->delete())->toThrow(LogicException::class);

    $dealAction = app(ManageDealAction::class);
    $dealAction->requestDelivery($deal, $freelancer, 'تم تسليم النسخة النهائية.');
    $dealAction->confirmDelivery($deal, $client);

    expect($deal->fresh()->status)->toBe(DealStatus::Completed)
        ->and($fWallet->fresh()->pending_cents)->toBe(72000)
        ->and($fWallet->fresh()->available_cents)->toBe(0);

    $this->travel(25)->days();
    $released = app(ReleasePendingEarningsAction::class)->execute();
    expect($released)->toBe(1)
        ->and(app(ReleasePendingEarningsAction::class)->execute())->toBe(0)
        ->and($fWallet->fresh()->pending_cents)->toBe(0)
        ->and($fWallet->fresh()->available_cents)->toBe(72000);

    $wdAction = app(RequestWithdrawalAction::class);
    $reviewWd = app(ReviewWithdrawalAction::class);

    $wd = $wdAction->execute($freelancer, '600', WithdrawalMethod::BankTransfer, 'EG38000000001234567890');
    expect($wd->requires_enhanced_review)->toBeTrue()
        ->and($fWallet->fresh()->available_cents)->toBe(12000)
        ->and($fWallet->fresh()->held_withdrawal_cents)->toBe(60000);

    $reviewWd->reject($wd, $admin, 'يرجى التأكد من رقم الحساب.');
    expect($wd->fresh()->status)->toBe(WithdrawalStatus::Rejected)
        ->and($fWallet->fresh()->available_cents)->toBe(72000)
        ->and($fWallet->fresh()->held_withdrawal_cents)->toBe(0);

    $wd2 = $wdAction->execute($freelancer, '100', WithdrawalMethod::PayPal, 'freelancer@example.com');
    $reviewWd->markTransferred($wd2, $admin, 'TRF-999');
    expect($wd2->fresh()->status)->toBe(WithdrawalStatus::Transferred)
        ->and($fWallet->fresh()->total_withdrawn_cents)->toBe(10000)
        ->and($fWallet->fresh()->held_withdrawal_cents)->toBe(0);

    $freelancer->forceFill(['security_cooldown_until' => now()->addHours(72), 'security_cooldown_reason' => 'تغيير كلمة المرور'])->save();
    expect(fn () => $wdAction->execute($freelancer, '50', WithdrawalMethod::PayPal, 'freelancer@example.com'))
        ->toThrow(ValidationException::class);
});

it('refunds client wallet on mutually approved deal cancellation', function (): void {
    $client = User::factory()->client()->create();
    $freelancer = User::factory()->freelancer()->create();
    $cWallet = Wallet::query()->create(['user_id' => $client->id, 'available_cents' => 30000]);
    Wallet::query()->create(['user_id' => $freelancer->id]);

    $project = Project::factory()->create(['client_id' => $client->id, 'status' => ProjectStatus::Open]);
    $proposal = Proposal::query()->create([
        'project_id' => $project->id, 'freelancer_id' => $freelancer->id,
        'amount_cents' => 25000, 'commission_rate_bps' => 1000, 'commission_cents' => 2500, 'net_amount_cents' => 22500,
        'duration_days' => 7, 'cover_letter' => 'تنفيذ كامل للمشروع.', 'status' => ProposalStatus::Pending, 'editable_until' => now()->addMinutes(15),
    ]);

    app(StartProposalPaymentAction::class)->execute($proposal, $client, PaymentGateway::Wallet, 'CANCEL-PAY-1');
    $deal = Deal::query()->firstOrFail();

    expect($cWallet->fresh()->available_cents)->toBe(5000);

    $dealAction = app(ManageDealAction::class);
    $dealAction->requestCancellation($deal, $client, 'اتفقنا على إلغاء المشروع');
    expect($deal->fresh()->status)->toBe(DealStatus::Active);

    $dealAction->approveCancellation($deal, $freelancer);
    expect($deal->fresh()->status)->toBe(DealStatus::Cancelled)
        ->and($cWallet->fresh()->available_cents)->toBe(30000);
});

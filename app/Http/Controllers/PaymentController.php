<?php

namespace App\Http\Controllers;

use App\Actions\Payments\FailPaymentAction;
use App\Actions\Payments\SettlePaymentAction;
use App\Actions\Payments\StartProposalPaymentAction;
use App\Actions\Payments\StartWalletTopupAction;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Http\Requests\StartPaymentRequest;
use App\Http\Requests\WalletTopupRequest;
use App\Models\Deal;
use App\Models\Payment;
use App\Models\Proposal;
use App\Services\PaymentGateways\PaymobGateway;
use App\Services\PaymentGateways\PayPalGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Throwable;

class PaymentController extends Controller
{
    public function startProposalPayment(
        StartPaymentRequest $request,
        Proposal $proposal,
        StartProposalPaymentAction $action,
    ): RedirectResponse {
        Gate::authorize('decide', $proposal);

        $gateway = PaymentGateway::from((string) $request->validated('gateway'));
        $result = $action->execute(
            $proposal,
            $request->user(),
            $gateway,
            $request->validated('idempotency_key'),
        );

        return redirect()->away($result['redirect_url']);
    }

    public function startWalletTopup(
        WalletTopupRequest $request,
        StartWalletTopupAction $action,
    ): RedirectResponse {
        $gateway = PaymentGateway::from((string) $request->validated('gateway'));
        $result = $action->execute(
            $request->user(),
            (string) $request->validated('amount'),
            $gateway,
            $request->validated('idempotency_key'),
        );

        return redirect()->away($result['redirect_url']);
    }

    public function paymobCallback(
        Request $request,
        PaymobGateway $paymob,
        SettlePaymentAction $settle,
        FailPaymentAction $fail,
    ): RedirectResponse {
        $query = $request->query();
        $reference = (string) ($query['merchant_order_id'] ?? $query['special_reference'] ?? '');
        $orderId = (string) ($query['order'] ?? '');

        $payment = Payment::query()
            ->where('gateway', PaymentGateway::Paymob)
            ->when($reference !== '', fn ($q) => $q->where('reference', $reference))
            ->when($reference === '' && $orderId !== '', fn ($q) => $q->where('gateway_order_id', $orderId))
            ->firstOrFail();

        Gate::authorize('view', $payment);

        if ($payment->status !== PaymentStatus::Paid && $paymob->verifyRedirectHmac($query)) {
            $amountMinor = (int) ($query['amount_cents'] ?? 0);
            $currency = strtoupper((string) ($query['currency'] ?? ''));
            $success = filter_var($query['success'] ?? false, FILTER_VALIDATE_BOOL);
            $pending = filter_var($query['pending'] ?? false, FILTER_VALIDATE_BOOL);

            if ($amountMinor === $payment->amount_charged_minor && $currency === $payment->currency_charged) {
                if ($success && ! $pending) {
                    $settle->execute($payment, isset($query['id']) ? (string) $query['id'] : null, ['source' => 'redirect_hmac']);
                } elseif (! $success && ! $pending) {
                    $fail->execute($payment, 'لم تنجح عملية الدفع عبر Paymob.');
                }
            }
        }

        return redirect()->route('payments.result', $payment);
    }

    public function paypalCallback(
        Request $request,
        PayPalGateway $paypal,
        SettlePaymentAction $settle,
        FailPaymentAction $fail,
    ): RedirectResponse {
        $reference = (string) $request->query('reference', '');
        $orderId = (string) $request->query('token', '');

        $payment = Payment::query()
            ->where('gateway', PaymentGateway::PayPal)
            ->when($reference !== '', fn ($q) => $q->where('reference', $reference))
            ->when($reference === '' && $orderId !== '', fn ($q) => $q->where('gateway_order_id', $orderId))
            ->firstOrFail();

        Gate::authorize('view', $payment);

        if ($payment->status === PaymentStatus::Pending && $orderId !== '') {
            try {
                $captured = $paypal->captureOrder($orderId, 'capture-'.$payment->reference);
                $status = strtoupper((string) ($captured['status'] ?? ''));
                $unit = $captured['purchase_units'][0]['payments']['captures'][0] ?? null;
                $amountStr = (string) ($unit['amount']['value'] ?? '0');
                $currency = strtoupper((string) ($unit['amount']['currency_code'] ?? ''));
                $receivedCents = (int) round(((float) $amountStr) * 100);

                if ($status === 'COMPLETED' && $currency === 'USD' && $receivedCents === $payment->amount_usd_cents) {
                    $settle->execute($payment, (string) ($unit['id'] ?? $orderId), ['source' => 'paypal_capture']);
                } else {
                    $fail->execute($payment, 'تعذّر التحقق من قيمة أو حالة عملية PayPal.');
                }
            } catch (Throwable) {
                $fail->execute($payment, 'تعذّر التقاط الدفعة من خادم PayPal.');
            }
        }

        return redirect()->route('payments.result', $payment);
    }

    public function sandbox(Payment $payment): View
    {
        abort_unless((bool) config('shagalni.payments.allow_sandbox_simulation', false), 404);
        Gate::authorize('view', $payment);

        return view('payments.sandbox', compact('payment'));
    }

    public function sandboxComplete(
        Request $request,
        Payment $payment,
        SettlePaymentAction $settle,
        FailPaymentAction $fail,
    ): RedirectResponse {
        abort_unless((bool) config('shagalni.payments.allow_sandbox_simulation', false), 404);
        Gate::authorize('view', $payment);

        if ($request->input('outcome') === 'pay') {
            $settle->execute($payment, 'SIM-TXN-'.$payment->reference, ['source' => 'local_sandbox']);
        } else {
            $fail->execute($payment, 'تم محاكاة فشل الدفع في بيئة التطوير.');
        }

        return redirect()->route('payments.result', $payment);
    }

    public function result(Payment $payment): View
    {
        Gate::authorize('view', $payment);

        $deal = Deal::query()
            ->where('payment_id', $payment->id)
            ->with('conversation:id,deal_id', 'project:id,title')
            ->first();

        return view('payments.result', compact('payment', 'deal'));
    }
}

<?php

namespace App\Services\PaymentGateways;

use App\Models\Payment;
use App\Models\User;
use App\ValueObjects\Money;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PayPalGateway implements PaymentGatewayInterface
{
    public function isConfigured(): bool
    {
        return (bool) config('shagalni.payments.paypal.enabled')
            && (string) config('shagalni.payments.paypal.client_id') !== ''
            && (string) config('shagalni.payments.paypal.client_secret') !== '';
    }

    public function createCheckout(Payment $payment, User $user, string $description): array
    {
        if (! $this->isConfigured()) {
            if ((bool) config('shagalni.payments.allow_sandbox_simulation', false)) {
                return [
                    'checkout_url' => route('payments.sandbox', $payment),
                    'gateway_order_id' => 'SIM-PPL-'.$payment->reference,
                ];
            }

            throw new RuntimeException('بوابة PayPal غير مهيأة حاليًا.');
        }

        $token = $this->accessToken();
        $amountValue = Money::fromCents($payment->amount_usd_cents, 'USD')->toDecimalString();

        $response = Http::timeout(20)
            ->withToken($token)
            ->withHeaders([
                'PayPal-Request-Id' => $payment->reference,
            ])
            ->post($this->baseUrl().'/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => $payment->reference,
                        'custom_id' => $payment->reference,
                        'description' => mb_substr($description, 0, 120),
                        'amount' => [
                            'currency_code' => 'USD',
                            'value' => $amountValue,
                        ],
                    ],
                ],
                'application_context' => [
                    'brand_name' => (string) config('shagalni.name_en', 'Shagalni'),
                    'user_action' => 'PAY_NOW',
                    'return_url' => route('payments.paypal.callback', ['reference' => $payment->reference]),
                    'cancel_url' => route('payments.result', $payment),
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('تعذّر إنشاء طلب الدفع لدى PayPal.');
        }

        $data = $response->json();
        $orderId = (string) ($data['id'] ?? '');
        $approveUrl = '';

        foreach ((array) ($data['links'] ?? []) as $link) {
            if (($link['rel'] ?? '') === 'approve') {
                $approveUrl = (string) ($link['href'] ?? '');
            }
        }

        if ($orderId === '' || $approveUrl === '') {
            throw new RuntimeException('استجابة PayPal غير مكتملة.');
        }

        return [
            'checkout_url' => $approveUrl,
            'gateway_order_id' => $orderId,
        ];
    }

    public function captureOrder(string $orderId, string $idempotencyKey): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('بوابة PayPal غير مهيأة حاليًا.');
        }

        $token = $this->accessToken();

        $response = Http::timeout(20)
            ->withToken($token)
            ->withHeaders([
                'PayPal-Request-Id' => $idempotencyKey,
                'Content-Type' => 'application/json',
            ])
            ->post($this->baseUrl().'/v2/checkout/orders/'.urlencode($orderId).'/capture', (object) []);

        if (! $response->successful()) {
            throw new RuntimeException('تعذّر التقاط عملية الدفع من PayPal.');
        }

        return (array) $response->json();
    }

    public function verifyWebhookSignature(array $headers, array $body): bool
    {
        $webhookId = (string) config('shagalni.payments.paypal.webhook_id');

        if (! $this->isConfigured() || $webhookId === '') {
            return false;
        }

        $token = $this->accessToken();

        $response = Http::timeout(15)
            ->withToken($token)
            ->post($this->baseUrl().'/v1/notifications/verify-webhook-signature', [
                'auth_algo' => $headers['paypal-auth-algo'][0] ?? '',
                'cert_url' => $headers['paypal-cert-url'][0] ?? '',
                'transmission_id' => $headers['paypal-transmission-id'][0] ?? '',
                'transmission_sig' => $headers['paypal-transmission-sig'][0] ?? '',
                'transmission_time' => $headers['paypal-transmission-time'][0] ?? '',
                'webhook_id' => $webhookId,
                'webhook_event' => $body,
            ]);

        return $response->successful() && ($response->json('verification_status') === 'SUCCESS');
    }

    private function accessToken(): string
    {
        $response = Http::timeout(15)
            ->asForm()
            ->withBasicAuth(
                (string) config('shagalni.payments.paypal.client_id'),
                (string) config('shagalni.payments.paypal.client_secret'),
            )
            ->post($this->baseUrl().'/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('تعذّر المصادقة مع PayPal.');
        }

        $token = (string) $response->json('access_token', '');

        if ($token === '') {
            throw new RuntimeException('لم يُسترجع رمز وصول PayPal.');
        }

        return $token;
    }

    private function baseUrl(): string
    {
        return config('shagalni.payments.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }
}

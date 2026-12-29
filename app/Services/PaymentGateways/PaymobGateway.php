<?php

namespace App\Services\PaymentGateways;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PaymobGateway implements PaymentGatewayInterface
{
    private const HMAC_FIELDS = [
        'amount_cents',
        'created_at',
        'currency',
        'error_occured',
        'has_parent_transaction',
        'id',
        'integration_id',
        'is_3d_secure',
        'is_auth',
        'is_capture',
        'is_refunded',
        'is_standalone_payment',
        'is_voided',
        'order',
        'owner',
        'pending',
        'source_data.pan',
        'source_data.sub_type',
        'source_data.type',
        'success',
    ];

    public function isConfigured(): bool
    {
        return (bool) config('shagalni.payments.paymob.enabled')
            && (string) config('shagalni.payments.paymob.secret_key') !== ''
            && (string) config('shagalni.payments.paymob.public_key') !== ''
            && (string) config('shagalni.payments.paymob.hmac_secret') !== ''
            && count((array) config('shagalni.payments.paymob.integration_ids', [])) > 0;
    }

    public function createCheckout(Payment $payment, User $user, string $description): array
    {
        if (! $this->isConfigured()) {
            if ((bool) config('shagalni.payments.allow_sandbox_simulation', false)) {
                return [
                    'checkout_url' => route('payments.sandbox', $payment),
                    'gateway_order_id' => 'SIM-PMB-'.$payment->reference,
                ];
            }

            throw new RuntimeException('بوابة Paymob غير مهيأة حاليًا.');
        }

        $baseUrl = (string) config('shagalni.payments.paymob.base_url');
        $secretKey = (string) config('shagalni.payments.paymob.secret_key');
        $publicKey = (string) config('shagalni.payments.paymob.public_key');
        $integrationIds = (array) config('shagalni.payments.paymob.integration_ids', []);

        $nameParts = preg_split('/\s+/u', trim($user->name)) ?: ['عميل'];
        $firstName = $nameParts[0] ?? 'عميل';
        $lastName = implode(' ', array_slice($nameParts, 1)) ?: 'شغلني';

        $response = Http::timeout(20)
            ->withHeaders([
                'Authorization' => 'Token '.$secretKey,
                'Content-Type' => 'application/json',
            ])
            ->post($baseUrl.'/v1/intention/', [
                'amount' => $payment->amount_charged_minor,
                'currency' => $payment->currency_charged,
                'payment_methods' => $integrationIds,
                'special_reference' => $payment->reference,
                'items' => [
                    [
                        'name' => mb_substr($description, 0, 50),
                        'amount' => $payment->amount_charged_minor,
                        'description' => mb_substr($description, 0, 120),
                        'quantity' => 1,
                    ],
                ],
                'billing_data' => [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $user->email,
                    'phone_number' => 'NA',
                    'apartment' => 'NA',
                    'floor' => 'NA',
                    'street' => 'NA',
                    'building' => 'NA',
                    'city' => 'Cairo',
                    'country' => 'EG',
                    'state' => 'Cairo',
                ],
                'redirection_url' => route('payments.paymob.callback'),
                'notification_url' => route('webhooks.paymob'),
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('تعذّر إنشاء جلسة الدفع لدى Paymob.');
        }

        $data = $response->json();
        $clientSecret = (string) ($data['client_secret'] ?? '');

        if ($clientSecret === '') {
            throw new RuntimeException('استجابة Paymob غير مكتملة.');
        }

        $checkoutUrl = $baseUrl.'/unifiedcheckout/?publicKey='.urlencode($publicKey).'&clientSecret='.urlencode($clientSecret);

        return [
            'checkout_url' => $checkoutUrl,
            'gateway_order_id' => (string) ($data['id'] ?? $data['intention_order_id'] ?? $payment->reference),
        ];
    }

    public function verifyWebhookHmac(array $obj, string $providedHmac): bool
    {
        $secret = (string) config('shagalni.payments.paymob.hmac_secret');

        if ($secret === '' || $providedHmac === '') {
            return false;
        }

        $concatenated = '';

        foreach (self::HMAC_FIELDS as $field) {
            $value = $this->extractField($obj, $field);
            $concatenated .= $this->normalizeHmacValue($value);
        }

        $computed = hash_hmac('sha512', $concatenated, $secret);

        return hash_equals(strtolower($computed), strtolower($providedHmac));
    }

    public function verifyRedirectHmac(array $query): bool
    {
        $providedHmac = (string) ($query['hmac'] ?? '');

        return $this->verifyWebhookHmac($query, $providedHmac);
    }

    public function sanitizePayload(array $payload): array
    {
        $obj = $payload['obj'] ?? $payload;

        if (is_array($obj) && isset($obj['source_data']['pan'])) {
            $obj['source_data']['pan'] = 'REDACTED';
        }

        if (isset($payload['obj']) && is_array($obj)) {
            $payload['obj'] = $obj;

            return $payload;
        }

        if (isset($payload['source_data_pan'])) {
            $payload['source_data_pan'] = 'REDACTED';
        }

        return $payload;
    }

    private function extractField(array $data, string $field): mixed
    {
        if ($field === 'order') {
            $order = $data['order'] ?? null;

            return is_array($order) ? ($order['id'] ?? '') : ($order ?? '');
        }

        if (str_contains($field, '.')) {
            $flatKey = str_replace('.', '_', $field);

            if (array_key_exists($flatKey, $data)) {
                return $data[$flatKey];
            }

            $parts = explode('.', $field);
            $current = $data;

            foreach ($parts as $part) {
                if (! is_array($current) || ! array_key_exists($part, $current)) {
                    return '';
                }

                $current = $current[$part];
            }

            return $current;
        }

        return $data[$field] ?? '';
    }

    private function normalizeHmacValue(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if ($value === null) {
            return '';
        }

        return (string) $value;
    }
}

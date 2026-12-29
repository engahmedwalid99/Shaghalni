<?php

namespace App\Http\Controllers;

use App\Enums\PaymentEventStatus;
use App\Enums\PaymentGateway;
use App\Jobs\ProcessPaymentEventJob;
use App\Models\PaymentEvent;
use App\Services\PaymentGateways\PaymobGateway;
use App\Services\PaymentGateways\PayPalGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function paymob(Request $request, PaymobGateway $paymob): JsonResponse
    {
        $payload = $request->all();
        $obj = (array) ($payload['obj'] ?? $payload);
        $hmac = (string) ($request->query('hmac') ?: $request->header('X-Paymob-Hmac', ''));
        $signatureValid = $paymob->verifyWebhookHmac($obj, $hmac);

        if (! $signatureValid) {
            return response()->json(['received' => false, 'error' => 'invalid_signature'], 401);
        }

        $eventKey = (string) ($obj['id'] ?? '').':'.(string) ($payload['type'] ?? 'TRANSACTION').':'.(($obj['success'] ?? false) ? '1' : '0');

        if ($eventKey === ':TRANSACTION:0') {
            $eventKey = hash('sha256', (string) $request->getContent());
        }

        $sanitized = $paymob->sanitizePayload($payload);

        $event = PaymentEvent::query()->firstOrCreate(
            [
                'gateway' => PaymentGateway::Paymob,
                'event_key' => $eventKey,
            ],
            [
                'event_type' => (string) ($payload['type'] ?? 'TRANSACTION'),
                'signature_valid' => true,
                'status' => PaymentEventStatus::Received,
                'payload' => $sanitized,
            ],
        );

        if ($event->wasRecentlyCreated) {
            ProcessPaymentEventJob::dispatch($event->id);
        }

        return response()->json(['received' => true], 200);
    }

    public function paypal(Request $request, PayPalGateway $paypal): JsonResponse
    {
        $payload = $request->all();
        $signatureValid = $paypal->verifyWebhookSignature($request->headers->all(), $payload);

        if (! $signatureValid) {
            return response()->json(['received' => false, 'error' => 'invalid_signature'], 401);
        }

        $eventId = (string) ($payload['id'] ?? '');
        $eventKey = $eventId !== '' ? $eventId : hash('sha256', (string) $request->getContent());

        $event = PaymentEvent::query()->firstOrCreate(
            [
                'gateway' => PaymentGateway::PayPal,
                'event_key' => $eventKey,
            ],
            [
                'event_type' => (string) ($payload['event_type'] ?? 'UNKNOWN'),
                'signature_valid' => true,
                'status' => PaymentEventStatus::Received,
                'payload' => $payload,
            ],
        );

        if ($event->wasRecentlyCreated) {
            ProcessPaymentEventJob::dispatch($event->id);
        }

        return response()->json(['received' => true], 200);
    }
}

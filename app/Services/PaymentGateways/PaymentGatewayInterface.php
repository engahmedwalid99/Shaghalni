<?php

namespace App\Services\PaymentGateways;

use App\Models\Payment;
use App\Models\User;

interface PaymentGatewayInterface
{
    public function createCheckout(Payment $payment, User $user, string $description): array;

    public function isConfigured(): bool;
}

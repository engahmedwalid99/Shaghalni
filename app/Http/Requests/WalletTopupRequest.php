<?php

namespace App\Http\Requests;

use App\Enums\PaymentGateway;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WalletTopupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:5', 'max:50000'],
            'gateway' => ['required', Rule::in([PaymentGateway::Paymob->value, PaymentGateway::PayPal->value])],
            'idempotency_key' => ['nullable', 'string', 'max:128'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.min' => 'الحد الأدنى لشحن الرصيد هو 5 دولارات.',
            'gateway.in' => 'يرجى اختيار بوابة دفع صالحة.',
        ];
    }
}

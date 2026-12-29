<?php

namespace App\Http\Requests;

use App\Enums\WithdrawalMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WithdrawalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:1', 'max:50000'],
            'method' => ['required', Rule::enum(WithdrawalMethod::class)],
            'account_details' => ['required', 'string', 'min:6', 'max:500'],
            'idempotency_key' => ['nullable', 'string', 'max:128'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'يرجى إدخال المبلغ المطلوب سحبه.',
            'method.required' => 'يرجى اختيار وسيلة الاستلام.',
            'account_details.required' => 'يرجى إدخال بيانات حساب الاستلام.',
        ];
    }
}

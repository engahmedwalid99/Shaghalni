<?php

namespace App\Http\Requests;

use App\Enums\WithdrawalMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingsPayoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'payout_method' => ['required', Rule::enum(WithdrawalMethod::class)],
            'payout_details' => ['required', 'string', 'min:6', 'max:500'],
        ];
    }
}

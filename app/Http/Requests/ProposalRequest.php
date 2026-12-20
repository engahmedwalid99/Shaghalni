<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cover_letter' => ['required', 'string', 'min:30', 'max:3000'],
            'price' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'delivery_days' => ['required', 'integer', 'min:1', 'max:365'],
        ];
    }
}

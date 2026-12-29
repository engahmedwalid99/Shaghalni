<?php

namespace App\Http\Requests;

use App\Enums\ReportReason;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', Rule::enum(ReportReason::class)],
            'message_id' => ['nullable', 'integer', 'exists:messages,id'],
            'details' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'يرجى تحديد سبب البلاغ.',
            'details.min' => 'يرجى توضيح تفاصيل البلاغ بـ 10 أحرف على الأقل.',
        ];
    }
}

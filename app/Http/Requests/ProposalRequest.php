<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:5', 'max:500000'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'cover_letter' => ['required', 'string', 'min:30', 'max:4000'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'يرجى تحديد قيمة العرض.',
            'amount.min' => 'أقل قيمة مسموحة للعرض هي 5 دولارات.',
            'duration_days.required' => 'يرجى تحديد مدة التنفيذ بالأيام.',
            'cover_letter.required' => 'يرجى كتابة تفاصيل العرض.',
            'cover_letter.min' => 'يجب ألا تقل تفاصيل العرض عن 30 حرفًا.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Enums\ExperienceLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:10', 'max:180'],
            'description' => ['required', 'string', 'min:40', 'max:8000'],
            'budget_min' => ['required', 'numeric', 'min:5', 'max:500000'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min', 'max:500000'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'deadline_at' => ['nullable', 'date', 'after_or_equal:today'],
            'experience_level' => ['required', Rule::enum(ExperienceLevel::class)],
            'skills' => ['required', 'array', 'min:1', 'max:8'],
            'skills.*' => ['integer', Rule::exists('skills', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان المشروع مطلوب.',
            'title.min' => 'يجب ألا يقل العنوان عن 10 أحرف.',
            'description.required' => 'وصف المشروع مطلوب.',
            'description.min' => 'يرجى كتابة وصف واضح لا يقل عن 40 حرفًا.',
            'budget_min.min' => 'الحد الأدنى للميزانية هو 5 دولارات.',
            'budget_max.gte' => 'الحد الأعلى للميزانية يجب أن يساوي أو يفوق الحد الأدنى.',
            'duration_days.min' => 'المدة يجب أن تكون يومًا واحدًا على الأقل.',
            'skills.required' => 'يرجى اختيار مهارة واحدة على الأقل.',
            'skills.min' => 'يرجى اختيار مهارة واحدة على الأقل.',
            'skills.max' => 'يمكن اختيار حتى 8 مهارات فقط.',
        ];
    }
}

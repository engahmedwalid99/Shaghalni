<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(['client', 'freelancer'])],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'يرجى إدخال الاسم الكامل.',
            'name.min' => 'يجب أن يتكون الاسم من 3 أحرف على الأقل.',
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.unique' => 'هذا البريد الإلكتروني مسجل مسبقًا.',
            'role.in' => 'يرجى اختيار دور صحيح (عميل أو مستقل).',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
            'terms.accepted' => 'يجب الموافقة على الشروط والأحكام وسياسة الخصوصية.',
        ];
    }
}

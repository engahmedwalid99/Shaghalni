<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingsProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'title' => ['nullable', 'string', 'max:160'],
            'nationality' => ['nullable', 'string', 'max:64'],
            'hourly_rate' => ['nullable', 'numeric', 'min:1', 'max:5000'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'skills' => ['nullable', 'array', 'max:15'],
            'skills.*' => ['integer', Rule::exists('skills', 'id')],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // الصلاحيات متظبطة في الـ routes والـ controller
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:10', 'max:150'],
            'description' => ['required', 'string', 'min:30', 'max:5000'],
            'budget_min' => ['required', 'numeric', 'min:5', 'max:1000000'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min', 'max:1000000'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }
}

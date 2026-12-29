<?php

namespace App\Http\Requests;

use App\Enums\MediaPurpose;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MediaPresignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'purpose' => ['required', Rule::enum(MediaPurpose::class)],
            'filename' => ['required', 'string', 'max:200'],
            'mime' => ['required', 'string', 'max:100'],
            'size' => ['required', 'integer', 'min:1', 'max:20971520'],
        ];
    }
}

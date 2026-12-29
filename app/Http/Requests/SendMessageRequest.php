<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'body' => ['nullable', 'string', 'max:'.config('shagalni.chat.max_message_length', 4000)],
            'attachment_id' => ['nullable', 'integer', 'exists:media_assets,id'],
        ];
    }
}

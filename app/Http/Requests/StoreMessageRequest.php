<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'text' => trim((string) $this->input('text', '')),
        ]);
    }

    public function rules(): array
    {
        return [
            'text' => ['required', 'string', 'min:1', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'text.required' => 'Message cannot be empty.',
            'text.max' => 'Message cannot be longer than 500 characters.',
        ];
    }
}

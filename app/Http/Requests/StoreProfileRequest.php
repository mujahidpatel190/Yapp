<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('username')) {
            $this->merge([
                'username' => trim((string) $this->input('username')),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'username' => [
                'required',
                'string',
                'min:3',
                'max:20',
                'regex:/^[A-Za-z0-9_]+$/',
                'unique:profiles,username',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Please choose a username.',
            'username.min' => 'Username must be at least 3 characters.',
            'username.max' => 'Username cannot be longer than 20 characters.',
            'username.regex' => 'Username may only contain letters, numbers, and underscores.',
            'username.unique' => 'That username is already taken. Please try another.',
        ];
    }
}

<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class ContactMessageRequest extends ApiRequestManager
{
    protected function prepareForValidation(): void
    {
        foreach (['name', 'email', 'phone', 'message'] as $field) {
            if ($this->filled($field)) {
                $this->merge([$field => trim((string) $this->input($field))]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string|max:5000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Field is required.',
            'email.required' => 'Field is required.',
            'email.email' => 'Invalid email address.',
            'message.required' => 'Field is required.',
            'message.max' => 'The message may not be longer than 5000 characters.',
        ];
    }
}

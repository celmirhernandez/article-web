<?php

namespace App\Laravel\Requests\Api\Admin;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class AdminRequest extends ApiRequestManager
{
    protected function prepareForValidation(): void
    {
        if ($this->filled('name')) {
            $this->merge(['name' => trim((string) $this->input('name'))]);
        }

        if ($this->filled('email')) {
            $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
        }
    }

    public function rules(): array
    {
        $id = $this->route('admin');

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($id),
            ],
            'password' => $id === null
                ? 'required|string|min:8|confirmed'
                : 'nullable|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Field is required.',
            'email.email' => 'Invalid email address.',
            'email.unique' => 'Email address is already in use.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'avatar.image' => 'Please upload an image file.',
            'avatar.mimes' => 'The photo must be a JPG, PNG, WebP or GIF image.',
        ];
    }
}

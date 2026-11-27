<?php

namespace App\Laravel\Requests\Portal;

use App\Laravel\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PortalStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if (is_string($this->username)) {
            $this->merge(['username' => strtolower(trim($this->username))]);
        }

        if (is_string($this->email)) {
            $this->merge(['email' => strtolower(trim($this->email))]);
        }

        if (is_string($this->name)) {
            $this->merge(['name' => strtoupper($this->name)]);
        }
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username'),
                Rule::notIn(User::RESERVED_USERNAMES),
            ],
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|same:password',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'username.not_in' => 'That username is reserved.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password_confirmation.required' => 'Please confirm your password.',
            'password_confirmation.same' => 'Password confirmation does not match.',
        ];
    }
}

<?php

namespace App\Laravel\Requests\BackOffice;

use Illuminate\Foundation\Http\FormRequest;

class AdminStoreRequest extends FormRequest
{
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
            'username' => 'required|string|max:255|unique:admins,username',
            'email' => 'required|email|unique:admins,email|max:255',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|same:password',
        ];
    }

    public function messages()
    {

        return [
            'name.required' => 'Name is required.',
            'username.required' => 'Username is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password_confirmation.required' => 'Please confirm your password.',
            'password_confirmation.same' => 'Password confirmation does not match.',
        ];
    }
}

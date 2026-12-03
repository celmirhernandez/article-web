<?php

namespace App\Laravel\Requests\BackOffice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticlesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('name')) {
            $this->merge(['name' => trim((string) $this->input('name'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'name' => "required|string|between:2,30|regex:/^[A-Za-z0-9'-. \s]+$/",
            'description' => 'required|string|min:2',
            'image' => $this->routeIs('backoffice.articles.store')
                ? 'required|image|mimes:jpeg,jpg,png'
                : 'nullable|image|mimes:jpeg,jpg,png',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Field is required.',
            'name.regex' => 'Invalid article title.',
            'name.between' => 'Article title should be between 2 to 30 characters only.',
            'user_id.exists' => 'Select an active author.',
            'image.image' => 'Please upload an image file.',
            'image.mimes' => 'Invalid image format.',
        ];
    }
}

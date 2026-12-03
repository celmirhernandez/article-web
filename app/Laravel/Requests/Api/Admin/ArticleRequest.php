<?php

namespace App\Laravel\Requests\Api\Admin;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class ArticleRequest extends ApiRequestManager
{
    protected function prepareForValidation(): void
    {
        if ($this->filled('name')) {
            $this->merge(['name' => trim((string) $this->input('name'))]);
        }
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'name' => "required|string|between:2,80|regex:/^[A-Za-z0-9'-. \s]+$/",
            'description' => 'required|string|min:2',
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'image' => $id === null
                ? 'required|image|mimes:jpeg,jpg,png|max:5000'
                : 'nullable|image|mimes:jpeg,jpg,png|max:5000',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Field is required.',
            'user_id.exists' => 'Select an active author.',
            'name.regex' => 'Invalid article title.',
            'name.between' => 'Article title should be between 2 to 80 characters only.',
            'description.min' => 'Description should be at least 2 characters.',
            'image.image' => 'Please upload an image file.',
            'image.mimes' => 'Invalid image format.',
            'image.max' => 'Maximum file size is 5MB.',
            'excerpt.max' => 'Excerpt may not be greater than 255 characters.',
            'seo_title.max' => 'SEO title may not be greater than 255 characters.',
            'seo_description.max' => 'SEO description may not be greater than 255 characters.',
            'category.max' => 'Category may not be greater than 255 characters.',
        ];
    }
}

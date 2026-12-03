<?php

namespace App\Laravel\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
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
            'name' => "required|string|between:2,80|regex:/^[A-Za-z0-9'-. \s]+$/",
            'description' => 'required|string|min:2',
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'image' => $this->routeIs('portal.articles.store')
                ? 'required|image|mimes:jpeg,jpg,png|max:5000'
                : 'nullable|image|mimes:jpeg,jpg,png|max:5000',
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
            'name.between' => 'Article title should be between 2 to 80 characters only.',
            'image.image' => 'Please upload an image file.',
            'image.mimes' => 'Invalid image format.',
            'image.max' => 'Maximum file size is 5MB.',
            'category.max' => 'Category may not be greater than 255 characters.',
        ];
    }
}

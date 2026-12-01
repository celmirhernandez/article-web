<?php

namespace App\Laravel\Requests\BackOffice;

use Illuminate\Foundation\Http\FormRequest;

class CmsPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title')),
            'seo_title' => trim((string) $this->input('seo_title')),
            'seo_description' => trim((string) $this->input('seo_description')),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Field is required.',
        ];
    }
}

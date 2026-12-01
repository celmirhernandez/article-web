<?php

namespace App\Laravel\Requests\BackOffice;

use Illuminate\Foundation\Http\FormRequest;

class CmsSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'logo_url' => 'nullable|string|max:500',
            'logo_alt' => 'nullable|string|max:255',
            'favicon_url' => 'nullable|string|max:500',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'footer_text' => 'nullable|string|max:500',
            'copyright' => 'nullable|string|max:255',
            'navigation_text' => 'nullable|string',
            'footer_links_text' => 'nullable|string',
            'social_links_text' => 'nullable|string',
            'contact.email' => 'nullable|email|max:255',
            'contact.phone' => 'nullable|string|max:50',
            'contact.address' => 'nullable|string|max:255',
            'contact.hours' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The site needs a name.',
            'contact.email.email' => 'The contact email is not a valid address.',
        ];
    }
}

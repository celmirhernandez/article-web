<?php

namespace App\Laravel\Requests\BackOffice;

use App\Laravel\Models\PageSection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CmsSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $type = $this->input('type');

        if (! $this->has('content') && in_array($type, PageSection::types(), true)) {
            $this->merge(['content' => PageSection::default_content($type)]);
        }

        $this->merge([
            'is_visible' => $this->boolean('is_visible'),
            'remove_image' => $this->boolean('remove_image'),
        ]);
    }

    public function rules(): array
    {
        $type = $this->input('type');
        $variants = array_keys(PageSection::TYPES[$type]['variants'] ?? []);

        $rules = [
            'type' => ['required', Rule::in(PageSection::types())],
            'is_visible' => 'boolean',
            'remove_image' => 'boolean',
            'image' => 'nullable|image|max:4096',
            'image_alt' => 'nullable|string|max:255',
        ];

        return array_merge($rules, match ($type) {
            'hero' => [
                'content.variant' => ['required', Rule::in($variants)],
                'content.eyebrow' => 'nullable|string|max:255',
                'content.headline' => 'required|string|max:255',
                'content.subheadline' => 'nullable|string|max:500',
                'content.meta' => 'nullable|string|max:255',
                'actions_text' => 'nullable|string',
            ],
            'rich_text' => [
                'content.variant' => ['required', Rule::in($variants)],
                'content.eyebrow' => 'nullable|string|max:255',
                'content.heading' => 'nullable|string|max:255',
                'content.body' => 'nullable|string',
            ],
            'article_list' => [
                'content.variant' => ['required', Rule::in($variants)],
                'content.eyebrow' => 'nullable|string|max:255',
                'content.heading' => 'nullable|string|max:255',
                'content.limit' => 'required|integer|min:1|max:12',
            ],
            default => [],
        });
    }

    public function messages(): array
    {
        return [
            'content.headline.required' => 'The hero needs a headline.',
            'content.limit.max' => 'The article list can show at most 12 articles.',
            'image.image' => 'The uploaded file must be an image.',
            'image.max' => 'The image may not be larger than 4 MB.',
        ];
    }
}

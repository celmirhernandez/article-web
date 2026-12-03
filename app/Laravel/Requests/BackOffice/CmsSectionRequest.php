<?php

namespace App\Laravel\Requests\BackOffice;

use App\Laravel\Models\Page;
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
        if ($this->routeIs('backoffice.cms.sections.reorder')) {
            return;
        }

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
        if ($this->routeIs('backoffice.cms.sections.reorder')) {
            $pageId = Page::where('slug', $this->route('page'))->value('id');

            return [
                'positions' => 'required|array',
                'positions.*' => [
                    'integer',
                    Rule::exists('page_sections', 'id')->where('page_id', $pageId),
                ],
            ];
        }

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
                'content.article_id' => ['nullable', 'integer', Rule::exists('articles', 'id')->whereNull('deleted_at')],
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
                'content.sort' => ['required', Rule::in(['newest', 'oldest', 'most_viewed'])],
            ],
            default => [],
        });
    }

    public function messages(): array
    {
        return [
            'content.headline.required' => 'The hero needs a headline.',
            'content.limit.max' => 'The article list can show at most 12 articles.',
            'content.article_id.exists' => 'The selected article no longer exists.',
            'content.sort.in' => 'Choose a valid article order.',
            'image.image' => 'The uploaded file must be an image.',
            'image.max' => 'The image may not be larger than 4 MB.',
            'positions.required' => 'The section order is missing.',
            'positions.array' => 'The section order is not valid.',
            'positions.*.integer' => 'The section order contains an invalid section.',
            'positions.*.exists' => 'The section order contains an unknown section.',
        ];
    }
}

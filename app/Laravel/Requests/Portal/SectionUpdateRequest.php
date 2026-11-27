<?php

namespace App\Laravel\Requests\Portal;

use App\Laravel\Models\PageSection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SectionUpdateRequest extends FormRequest
{
    /**
     * @var array<string, array<string, mixed>>
     */
    protected const RULES = [
        'hero' => [
            'article_id' => ['nullable', 'integer'],
            'title' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'deck' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'remove_image' => ['nullable', 'boolean'],
            'cta_label' => ['nullable', 'string', 'max:100'],
            'url' => ['nullable', 'url', 'max:255'],
        ],
        'article_list' => [
            'title' => ['nullable', 'string', 'max:255'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:24'],
            'cta_label' => ['nullable', 'string', 'max:100'],
            'url' => ['nullable', 'url', 'max:255'],
        ],
    ];

    public function rules()
    {
        $type = $this->route('section')->type;
        $rules = self::RULES[$type] ?? [];

        if (array_key_exists('article_id', $rules)) {
            $rules['article_id'][] = Rule::exists('articles', 'id')
                ->where(fn ($query) => $query->where('user_id', auth('web')->id()));
        }

        return [
            'variant' => ['required', 'string', Rule::in(array_keys(PageSection::variants($type)))],
            ...$rules,
        ];
    }
}

<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class PageSection extends Model
{
    public const TYPES = [
        'hero' => [
            'label' => 'Hero',
            'description' => 'Large opening statement with optional image and buttons.',
            'variants' => [
                'standard' => 'Standard',
                'centered' => 'Centered',
                'editorial' => 'Editorial',
                'compact' => 'Compact',
            ],
            'supports_image' => true,
        ],
        'rich_text' => [
            'label' => 'Rich text',
            'description' => 'A heading and a block of body copy.',
            'variants' => [
                'standard' => 'Standard',
                'editorial' => 'Editorial',
            ],
            'supports_image' => false,
        ],
        'article_list' => [
            'label' => 'Article list',
            'description' => 'The latest published articles in a grid or list.',
            'variants' => [
                'grid' => 'Grid',
                'list' => 'List',
            ],
            'supports_image' => false,
        ],
    ];

    protected $table = 'page_sections';

    protected $fillable = [
        'page_id',
        'type',
        'content',
        'image_path',
        'image_alt',
        'position',
        'is_visible',
    ];

    protected $casts = [
        'content' => 'array',
        'position' => 'integer',
        'is_visible' => 'boolean',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position');
    }

    public static function types(): array
    {
        return array_keys(self::TYPES);
    }

    public static function options(): array
    {
        return collect(self::TYPES)
            ->mapWithKeys(fn (array $definition, string $type) => [$type => $definition['label']])
            ->all();
    }

    public static function definition(string $type): array
    {
        if (! isset(self::TYPES[$type])) {
            throw new InvalidArgumentException("Unknown section type [{$type}].");
        }

        return self::TYPES[$type];
    }

    public static function variants(string $type): array
    {
        return self::definition($type)['variants'];
    }

    public static function supports_image(string $type): bool
    {
        return self::definition($type)['supports_image'];
    }

    public static function public_view(string $type): string
    {
        self::definition($type);

        return "web._components.section-{$type}";
    }

    public static function form_view(string $type): string
    {
        self::definition($type);

        return "backoffice.cms.section-{$type}-form";
    }

    public static function default_content(string $type): array
    {
        return match ($type) {
            'hero' => [
                'variant' => 'standard',
                'eyebrow' => 'New section',
                'headline' => 'A headline worth reading.',
                'subheadline' => 'Add a short supporting line here.',
                'meta' => '',
                'actions' => [],
            ],
            'rich_text' => [
                'variant' => 'standard',
                'eyebrow' => '',
                'heading' => 'A new section',
                'body' => '',
            ],
            'article_list' => [
                'variant' => 'grid',
                'eyebrow' => 'Latest',
                'heading' => 'Fresh from the desk',
                'limit' => 6,
            ],
            default => [],
        };
    }

    public function field(string $key, $default = null)
    {
        return data_get($this->content, $key, $default);
    }
}

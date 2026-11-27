<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class PageSection extends Model
{
    /**
     * The available section types.
     *
     * @var array<string, array<string, mixed>>
     */
    public const TYPES = [
        'hero' => [
            'label' => 'Hero',
            'variants' => [
                'home' => 'Home',
                'articles' => 'Articles',
                'about' => 'About',
                'contact' => 'Contact',
            ],
            'supports_image' => true,
        ],
        'article_list' => [
            'label' => 'Article list',
            'variants' => [
                'default' => 'Default',
            ],
            'supports_image' => false,
        ],
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'page_id',
        'type',
        'content',
        'position',
        'is_visible',
        'image_path',
        'image_alt',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content' => 'array',
            'position' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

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

    /**
     * @return list<string>
     */
    public static function types(): array
    {
        return array_keys(self::TYPES);
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::TYPES as $type => $definition) {
            $options[$type] = $definition['label'];
        }

        return $options;
    }

    /**
     * @return array<string, mixed>
     */
    public static function definition(string $type): array
    {
        if (! isset(self::TYPES[$type])) {
            throw new InvalidArgumentException("Unknown section type [{$type}].");
        }

        return self::TYPES[$type];
    }

    public static function publicView(string $type): string
    {
        self::definition($type);

        return "web._components.section-{$type}";
    }

    public static function formView(string $type): string
    {
        self::definition($type);

        return "portal.cms.section-{$type}-form";
    }

    /**
     * @return array<string, string>
     */
    public static function variants(string $type): array
    {
        return self::definition($type)['variants'] ?? [];
    }

    public static function supportsImage(string $type): bool
    {
        return (bool) (self::definition($type)['supports_image'] ?? false);
    }
}

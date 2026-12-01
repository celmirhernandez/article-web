<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'key',
        'value',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    public static function get(string $key, $default = null)
    {
        return static::query()->where('key', $key)->first()?->value ?? $default;
    }

    public static function set(string $key, array $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function site(): array
    {
        return array_replace(self::site_defaults(), self::get('site', []));
    }

    public static function site_defaults(): array
    {
        return [
            'name' => 'The Blogs',
            'tagline' => 'Notes on craft, culture, and the everyday.',
            'description' => 'An independent journal for essays, interviews, and ideas worth slowing down for.',
            'logo_url' => '',
            'logo_alt' => 'The Blogs',
            'favicon_url' => '',
            'seo_title' => 'The Blogs — Stories for the curious',
            'seo_description' => 'An independent journal for essays, interviews, and ideas worth slowing down for.',
            'navigation' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'About', 'url' => '/about'],
                ['label' => 'Articles', 'url' => '/articles'],
                ['label' => 'Contact', 'url' => '/contact'],
            ],
            'footer_text' => 'Independent publishing, thoughtfully made.',
            'footer_links' => [
                ['label' => 'About', 'url' => '/about'],
                ['label' => 'Articles', 'url' => '/articles'],
                ['label' => 'Contact', 'url' => '/contact'],
            ],
            'social_links' => [],
            'contact' => [
                'email' => 'hello@theblogs.test',
                'phone' => '',
                'address' => '',
                'hours' => '',
            ],
            'copyright' => '© '.date('Y').' The Blogs. All rights reserved.',
        ];
    }

    public static function links_to_lines(array $links): string
    {
        return collect($links)
            ->map(fn ($link) => trim((string) ($link['label'] ?? '')).' | '.trim((string) ($link['url'] ?? '')))
            ->implode("\n");
    }

    public static function lines_to_links(?string $lines): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $lines))
            ->map(function (string $line) {
                [$label, $url] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');

                return ['label' => $label, 'url' => $url];
            })
            ->filter(fn (array $link) => $link['label'] !== '' && $link['url'] !== '')
            ->values()
            ->all();
    }
}

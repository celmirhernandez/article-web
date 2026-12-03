<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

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
                'featured' => 'Featured',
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

        return "backoffice._components.cms-section-{$type}-form";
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
                'article_id' => null,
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
                'sort' => 'newest',
            ],
            default => [],
        };
    }

    public function field(string $key, $default = null)
    {
        return data_get($this->content, $key, $default);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return Storage::disk('local')->temporaryUrl($this->image_path, now()->addDays(7));
    }

    /**
     * Store an image for the section, replacing any existing one.
     */
    public function storeImage(UploadedFile $file): void
    {
        $disk = Storage::disk('local');
        $file_name = create_filename(strtolower($file->extension() ?: 'jpg'));
        $path = "section-images/{$file_name}";

        if (! $disk->putFileAs('section-images', $file, $file_name)) {
            throw new RuntimeException('Unable to store the section image.');
        }

        $previous = $this->image_path;
        $this->image_path = $path;

        try {
            $this->save();
        } catch (Throwable $exception) {
            $disk->delete($path);

            throw $exception;
        }

        $this->deleteImageFile($previous, $path);
    }

    public function deleteImage(): void
    {
        $previous = $this->image_path;
        $this->image_path = null;
        $this->save();

        $this->deleteImageFile($previous);
    }

    public function deleteImageFile(?string $path, ?string $keep = null): void
    {
        if (! $path || $path === $keep) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        Storage::disk('local')->delete($path);
    }
}

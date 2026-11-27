<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpts',
        'description',
        'image_path',
        'user_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [];

    protected static function booted(): void
    {
        static::saving(function (Article $article) {
            if (blank($article->slug)) {
                $article->slug = $article->generateUniqueSlug();
            }
        });
    }

    protected function description(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => self::sanitizeHtml($value),
        );
    }

    public static function sanitizeHtml(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $allowed = ['a', 'b', 'blockquote', 'br', 'em', 'h1', 'h2', 'h3', 'i', 'li', 'ol', 'p', 'strong', 'u', 'ul'];
        $dropped = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'button', 'textarea', 'select', 'option', 'meta', 'link', 'base'];

        $dom = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="article-content">'.$html.'</div></body></html>', LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $xpath = new \DOMXPath($dom);
        $container = $xpath->query('//*[@id="article-content"]')->item(0);

        if (! $container) {
            return '';
        }

        $nodes = iterator_to_array($xpath->query('.//*', $container));

        foreach (array_reverse($nodes) as $node) {
            $name = strtolower($node->nodeName);

            if (in_array($name, $dropped, true)) {
                $node->parentNode?->removeChild($node);

                continue;
            }

            if (! in_array($name, $allowed, true)) {
                while ($node->firstChild) {
                    $node->parentNode->insertBefore($node->firstChild, $node);
                }

                $node->parentNode->removeChild($node);

                continue;
            }

            $href = $name === 'a' ? $node->getAttribute('href') : '';

            while ($node->attributes->length > 0) {
                $node->removeAttribute($node->attributes->item(0)->nodeName);
            }

            if ($name === 'a' && $href !== '' && preg_match('/^(https?:\/\/|mailto:|tel:|\/|#)/i', $href)) {
                $node->setAttribute('href', $href);
                $node->setAttribute('rel', 'noopener noreferrer');
            }
        }

        $clean = '';
        foreach ($container->childNodes as $child) {
            $clean .= $dom->saveHTML($child);
        }

        return trim($clean);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOwnedBy(Builder $query, ?int $userId): Builder
    {
        return is_null($userId)
            ? $query->whereNull('user_id')
            : $query->where('user_id', $userId);
    }

    protected function generateUniqueSlug(): string
    {
        $base = Str::limit(Str::slug((string) $this->title) ?: 'article', 240, '');
        $slug = $base;
        $suffix = 2;

        while ($this->slugExists($slug)) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    protected function slugExists(string $slug): bool
    {
        $query = static::withTrashed()->where('slug', $slug);

        if ($this->exists) {
            $query->whereKeyNot($this->getKey());
        }

        return is_null($this->user_id)
            ? $query->whereNull('user_id')->exists()
            : $query->where('user_id', $this->user_id)->exists();
    }
}

<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Builder;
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

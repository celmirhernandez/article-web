<?php

namespace App\Laravel\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use Notifiable;
    use SoftDeletes;

    public const RESERVED_USERNAMES = [
        'about',
        'articles',
        'article',
        'contact',
        'home',
        'user',
        'admin',
        'login',
        'register',
        'logout',
        'api',
        'assets',
        'uploads',
        'cms',
        'portal',
        'profile',
        'dashboard',
        'www',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'avatar_path',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [
            'iss' => env('JWT_ISSUER'),
        ];
    }

    public function pages()
    {
        return $this->hasMany(Page::class);
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function provisionPages(): void
    {
        $pages = [
            'home' => 'Home',
            'articles' => 'Articles',
            'about' => 'About Us',
            'contact' => 'Contact Us',
        ];

        foreach ($pages as $slug => $title) {
            $page = $this->pages()->withTrashed()->firstOrNew(['slug' => $slug]);

            if (! $page->exists) {
                $page->title = $title;
                $page->save();

                continue;
            }

            if ($page->trashed()) {
                ~$page->restore();
            }

            if (blank($page->title)) {
                $page->title = $title;
                $page->save();
            }
        }
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar_path ? asset($this->avatar_path) : null;
    }

    protected static function newFactory()
    {
        return UserFactory::new();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

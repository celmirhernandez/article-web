<?php namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Article extends Model{
    use SoftDeletes;
    /**
     * Enable soft delete in table
     * @var boolean
     */
    protected $softDelete = true;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'articles';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that created within the model.
     *
     * @var array
     */
    protected $appends = [];

    public function getDirectoryAttribute($value){
        return str_replace(env("AWS_S3_URL"),env("AWS_S3_CDN"),$value);
    }

    public function user(){
        return $this->belongsTo('App\Laravel\Models\User', 'user_id','id');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->directory || ! $this->filename) {
            return null;
        }

        return rtrim((string) $this->directory, '/').'/resized/'.$this->filename;
    }

    public function to_public_array(bool $with_content = false): array
    {
        $data = [
            'id' => $this->id,
            'title' => $this->name ?: '',
            'author' => $this->user?->name,
            'description' => $this->description,
            'excerpt' => $this->excerpt,
            'category' => $this->category,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'date' => $this->created_at?->format('M j, Y'),
            'date_time' => $this->created_at?->toIso8601String(),
            'url' => route('web.article', $this->id),
            'image_url' => $this->image_url,
            'image_alt' => $this->name ?: '',
        ];

        if ($with_content) {
            $data['content'] = $this->content;
        }

        return $data;
    }

}

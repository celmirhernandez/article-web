<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\Article;
use League\Fractal\TransformerAbstract;

use App\Laravel\Traits\ResponseGenerator;

class ArticleTransformer extends TransformerAbstract{
    use ResponseGenerator;

    public function transform(Article $article) {
        return [
            'id' => $article->id ?:0,
            'user_id' => $article->user_id ?: 0,
            'name' => $article->name ?: "",
            'author' => $article->user?->name,
            'views_count' => $article->views_count ?: 0,
            'description' => $article->description ?: "",
            'content' => $article->content ?: "",
            'excerpt' => $article->excerpt ?: "",
            'category' => $article->category ?: "",
            'seo_title' => $article->seo_title ?: "",
            'seo_description' => $article->seo_description ?: "",
            'date_created' => $this->date_response($article->created_at),
            'date_modified' => $this->date_response($article->updated_at),
            'image' => $this->image_response($article->directory,$article->filename)
        ];
    }
}

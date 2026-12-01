<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;

class ArticlesController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Articles';
        $this->data['articles'] = Article::query()
            ->where('user_id', auth('web')->id())
            ->whereNotNull('name')
            ->whereRaw("TRIM(name) <> ''")
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Article $article) => $article->to_public_array());

        return view('portal.articles.index', $this->data);
    }
}

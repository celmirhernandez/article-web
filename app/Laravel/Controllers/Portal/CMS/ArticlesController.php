<?php

namespace App\Laravel\Controllers\Portal\CMS;

use App\Laravel\Controllers\Portal\MainController;
use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;

class ArticlesController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['articles'] = Article::orderBy('id', 'desc')->paginate(10);

        return view('portal.cms.articles.index', $this->data);
    }

    public function create()
    {
        return view('portal.cms.articles.create', $this->data);
    }

    public function show(PageRequest $request, $id = null)
    {
        $this->data['articles'] = Article::find($id);

        return view('portal.cms.article', $this->data);
    }

    public function store(PageRequest $request) {}
}

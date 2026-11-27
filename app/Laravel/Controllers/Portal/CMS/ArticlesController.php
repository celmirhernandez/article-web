<?php

namespace App\Laravel\Controllers\Portal\CMS;

use App\Laravel\Controllers\Portal\MainController;
use App\Laravel\Requests\PageRequest;

class ArticlesController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->currentPage('articles');

        return view('portal.cms.articles', $this->data);
    }
}

<?php

namespace App\Laravel\Controllers\Portal\CMS;

use App\Laravel\Controllers\Portal\MainController;
use App\Laravel\Requests\PageRequest;

class AboutController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->currentPage('about');

        return view('portal.cms.about', $this->data);
    }
}

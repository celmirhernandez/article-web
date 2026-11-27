<?php

namespace App\Laravel\Controllers\Portal\CMS;

use App\Laravel\Controllers\Portal\MainController;
use App\Laravel\Requests\PageRequest;

class HomeController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->currentPage('home');

        return view('portal.cms.home', $this->data);
    }
}

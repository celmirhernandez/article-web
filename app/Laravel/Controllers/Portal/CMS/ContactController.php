<?php

namespace App\Laravel\Controllers\Portal\CMS;

use App\Laravel\Controllers\Portal\MainController;
use App\Laravel\Requests\PageRequest;

class ContactController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->currentPage('contact');

        return view('portal.cms.contact', $this->data);
    }
}

<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Requests\PageRequest;

class MainController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Admin';
        $this->data['website_name'] = 'The Blogs';
    }

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Dashboard';

        return view('backoffice.index', $this->data);
    }
}

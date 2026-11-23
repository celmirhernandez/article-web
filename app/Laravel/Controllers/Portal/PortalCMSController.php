<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;

class PortalCMSController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Content Management System';
    }

    public function index(PageRequest $request) {}

    public function home(PageRequest $request)
    {
        return view('portal.cms.home');
    }

    public function about(PageRequest $request)
    {
        return view('portal.cms.about');
    }

    public function contact(PageRequest $request)
    {
        return view('portal.cms.contact');
    }

    public function articles(PageRequest $request)
    {
        return view('portal.cms.articles');
    }
}

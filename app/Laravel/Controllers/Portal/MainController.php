<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\PortalUpdateRequest;

class MainController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Member Portal';
        $this->data['website_name'] = 'The Blogs';
    }

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Dashboard';

        return view('portal.index', $this->data);
    }

    public function profile(PageRequest $request)
    {
        $this->data['user'] = auth('web')->user();

        return view('portal.profile', $this->data);
    }

    public function update_profile(PortalUpdateRequest $request) {}
}

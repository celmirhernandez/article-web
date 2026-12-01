<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\Setting;
use App\Laravel\Requests\PageRequest;

class MainController extends Controller
{
    public function __construct()
    {
        $this->data = ['website_name' => Setting::site()['name']];
    }

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Dashboard';

        return view('portal.index', $this->data);
    }
}

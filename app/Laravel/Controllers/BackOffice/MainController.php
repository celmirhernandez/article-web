<?php

namespace App\Laravel\Controllers\BackOffice;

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
        return view('backoffice.dashboard', $this->data);
    }
}

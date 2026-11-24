<?php

namespace App\Laravel\Controllers\Portal\CMS;

use App\Laravel\Controllers\Portal\MainController;
use App\Laravel\Models\Page;
use App\Laravel\Requests\PageRequest;

class AboutController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['content'] = Page::firstOrNew(['title' => 'about']);

        return view('portal.cms.about', $this->data);
    }

    public function store(PageRequest $request)
    {
        Page::updateOrCreate(
            ['title' => 'about'],
            ['content' => $request->input('page')]
        );

        return redirect()->refresh();
    }
}

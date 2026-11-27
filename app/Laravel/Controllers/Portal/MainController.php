<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\Page;
use App\Laravel\Requests\PageRequest;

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

    protected function currentPage(string $slug): Page
    {
        $user = auth('web')->user();
        $user->provisionPages();

        $page = $user->pages()
            ->with('sections')
            ->where('slug', $slug)
            ->firstOrFail();

        $this->data['page'] = $page;
        $this->data['page_title'] = $page->title;

        return $page;
    }
}

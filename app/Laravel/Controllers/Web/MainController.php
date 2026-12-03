<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Models\Page;
use App\Laravel\Models\Setting;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Web\ContactMessageRequest;

class MainController extends Controller
{
    public function __construct()
    {
        $this->data = [
            'site' => Setting::site(),
        ];
    }

    public function index(PageRequest $request)
    {
        return $this->renderPage('home', 'Home', 'web.home');
    }

    public function about(PageRequest $request)
    {
        return $this->renderPage('about', 'About', 'web.about');
    }

    public function contact(PageRequest $request)
    {
        return $this->renderPage('contact', 'Contact', 'web.contact');
    }

    public function submitContact(ContactMessageRequest $request)
    {
        ContactMessage::create($request->validated());

        return redirect()
            ->route('web.contact')
            ->withFragment('contact-form')
            ->with('contact-status', 'Thanks for reaching out. Your message has been sent.');
    }

    public function articles(PageRequest $request)
    {
        $page = $this->page('articles');

        $this->data['page_title'] = 'Articles';
        $this->data['page'] = $this->pageData($page);
        $this->data['sections'] = $page?->sections ?? collect();
        $this->data['articles'] = Article::query()
            ->with('user')
            ->whereNotNull('name')
            ->whereRaw("TRIM(name) <> ''")
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Article $article) => $article->to_public_array());

        return view('web.articles', $this->data);
    }

    public function article(PageRequest $request, Article $article)
    {
        $article->increment('views_count');
        $article->loadMissing('user');

        $this->data['page_title'] = $article->name ?: 'Article';
        $this->data['page'] = [
            'title' => $article->name,
            'description' => $article->excerpt ?: $article->description,
            'seo_title' => $article->seo_title,
            'seo_description' => $article->seo_description,
        ];
        $this->data['article'] = $article->to_public_array(true);

        return view('web.article', $this->data);
    }

    protected function renderPage(string $slug, string $title, string $view)
    {
        $page = $this->page($slug);

        $this->data['page_title'] = $title;
        $this->data['page'] = $this->pageData($page);
        $this->data['sections'] = $page?->sections ?? collect();

        return view($view, $this->data);
    }

    protected function page(string $slug): ?Page
    {
        return Page::published()
            ->where('slug', $slug)
            ->with(['sections' => fn ($query) => $query->visible()->ordered()])
            ->first();
    }

    protected function pageData(?Page $page): ?array
    {
        return $page ? [
            'title' => $page->title,
            'seo_title' => $page->seo_title,
            'seo_description' => $page->seo_description,
        ] : null;
    }
}

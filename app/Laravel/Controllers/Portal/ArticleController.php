<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\ArticleRequest;
use App\Laravel\Services\ImageUploader;
use Illuminate\Support\Facades\DB;
use Throwable;

class ArticleController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Articles';
        $this->data['articles'] = Article::query()
            ->with('user')
            ->where('user_id', auth('web')->id())
            ->whereNotNull('name')
            ->whereRaw("TRIM(name) <> ''")
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Article $article) => $article->to_public_array() + [
                'views_count' => (int) $article->views_count,
                'show_url' => route('portal.articles.show', $article->id),
                'edit_url' => route('portal.articles.edit', $article->id),
            ]);

        return view('portal.articles.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        $this->data['page_title'] = 'New Article';

        return view('portal.articles.create', $this->data);
    }

    public function store(ArticleRequest $request)
    {
        DB::beginTransaction();

        try {
            $article = new Article;
            $article->user_id = auth('web')->id();
            $article->name = $request->input('name');
            $article->description = $request->input('description');
            $article->content = $request->input('content');
            $article->excerpt = $request->input('excerpt');
            $article->seo_title = $request->input('seo_title');
            $article->seo_description = $request->input('seo_description');
            $article->category = $request->input('category');

            $this->storeImage($article, $request);

            $article->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your article has been published.');

            return redirect()->route('portal.articles.index');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to save your article. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function show(PageRequest $request, $id)
    {
        $article = $this->findOwnedArticle($id);

        $this->data['page_title'] = $article->name ?: 'Article';
        $this->data['article'] = $article;

        return view('portal.articles.show', $this->data);
    }

    public function edit(PageRequest $request, $id)
    {
        $article = $this->findOwnedArticle($id);

        $this->data['page_title'] = 'Edit Article';
        $this->data['article'] = $article;

        return view('portal.articles.edit', $this->data);
    }

    public function update(ArticleRequest $request, $id)
    {
        $article = $this->findOwnedArticle($id);

        DB::beginTransaction();

        try {
            $article->name = $request->input('name');
            $article->description = $request->input('description');
            $article->content = $request->input('content', $article->content);
            $article->excerpt = $request->input('excerpt', $article->excerpt);
            $article->seo_title = $request->input('seo_title', $article->seo_title);
            $article->seo_description = $request->input('seo_description', $article->seo_description);
            $article->category = $request->input('category', $article->category);

            $this->storeImage($article, $request);

            $article->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your article has been updated.');

            return redirect()->route('portal.articles.show', $article->id);
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your article. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function destroy(PageRequest $request, $id)
    {
        $article = $this->findOwnedArticle($id);

        DB::beginTransaction();

        try {
            $article->delete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your article has been deleted.');

            return redirect()->route('portal.articles.index');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to delete your article. Please try again.');

            return redirect()->back();
        }
    }

    private function findOwnedArticle($id): Article
    {
        return Article::query()
            ->with('user')
            ->where('user_id', auth('web')->id())
            ->findOrFail($id);
    }

    private function storeImage(Article $article, ArticleRequest $request): void
    {
        if (! $request->hasFile('image')) {
            return;
        }

        $image = ImageUploader::uploadAutoResize($request->file('image'), 'uploads/articles/images');

        $article->path = $image['path'];
        $article->directory = $image['directory'];
        $article->filename = $image['filename'];
        $article->source = $image['source'];
    }
}

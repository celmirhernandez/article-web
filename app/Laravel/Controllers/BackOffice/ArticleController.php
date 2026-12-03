<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use App\Laravel\Requests\BackOffice\ArticlesRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Services\ImageUploader;
use Illuminate\Support\Facades\DB;
use Throwable;

class ArticleController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Articles';
        $this->data['show_deleted'] = $request->boolean('trashed');

        $query = Article::query()->with('user');

        if ($this->data['show_deleted']) {
            $query->onlyTrashed();
        }

        $this->data['articles'] = $query->latest()->paginate(10)->withQueryString();

        return view('backoffice.articles.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        $this->data['page_title'] = 'Create article';
        $this->data['users'] = User::query()->orderBy('name')->get();

        return view('backoffice.articles.form', $this->data);
    }

    public function show(PageRequest $request, $id)
    {
        $this->data['page_title'] = 'Article details';
        $this->data['article'] = Article::withTrashed()->with('user')->findOrFail($id);
        $this->data['users'] = User::query()->orderBy('name')->get();

        return view('backoffice.articles.form', $this->data);
    }

    public function store(ArticlesRequest $request)
    {
        DB::beginTransaction();

        try {
            $article = new Article;
            $article->user_id = $request->input('user_id');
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
            session()->flash('notification-msg', 'Article was successfully created.');

            return redirect()->route('backoffice.articles.index');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to create the article. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function update(ArticlesRequest $request, $id)
    {
        $article = Article::findOrFail($id);

        DB::beginTransaction();

        try {
            $article->user_id = $request->input('user_id');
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
            session()->flash('notification-msg', 'Article was successfully updated.');

            return redirect()->route('backoffice.articles.show', $article->id);
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update the article. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function destroy(PageRequest $request, $id)
    {
        $article = Article::findOrFail($id);

        DB::beginTransaction();

        try {
            $article->delete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article was successfully archived.');

            return redirect()->route('backoffice.articles.index');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to archive the article. Please try again.');

            return redirect()->back();
        }
    }

    public function restore(PageRequest $request, $id)
    {
        $article = Article::onlyTrashed()->findOrFail($id);

        DB::beginTransaction();

        try {
            $article->restore();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article was successfully restored.');

            return redirect()->route('backoffice.articles.index', ['trashed' => 1]);
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to restore the article. Please try again.');

            return redirect()->back();
        }
    }

    private function storeImage(Article $article, ArticlesRequest $request): void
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

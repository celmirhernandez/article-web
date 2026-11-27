<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Services\ImageUploader;

class ArticlesController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['show_deleted'] = $request->boolean('trashed');

        $this->data['articles'] = $this->data['show_deleted']
            ? Article::ownedBy(auth('web')->id())->onlyTrashed()->with('user')->orderBy('id', 'desc')->paginate(10)->withQueryString()
            : Article::ownedBy(auth('web')->id())->with('user')->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('portal.articles.index', $this->data);
    }

    public function create()
    {
        return view('portal.articles.create', $this->data);
    }

    public function show(PageRequest $request, $id = null)
    {
        $this->data['article'] = Article::ownedBy(auth('web')->id())->with('user')->findOrFail($id);

        return view('portal.articles.show', $this->data);
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['article'] = Article::ownedBy(auth('web')->id())->findOrFail($id);

        return view('portal.articles.edit', $this->data);
    }

    public function store(PageRequest $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpts' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        try {
            unset($validated['image']);

            if ($request->hasFile('image')) {
                $image = ImageUploader::uploadAutoResize($request->file('image'), 'uploads/articles/images');
                $validated['image_path'] = $image['path'].'/'.$image['filename'];
            }

            $validated['user_id'] = auth('web')->id();

            Article::create($validated);

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article was successfully created.');

            return redirect()->route('portal.articles.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back()->withInput();
        }
    }

    public function update(PageRequest $request, $id = null)
    {
        $article = Article::ownedBy(auth('web')->id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpts' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        try {
            unset($validated['image']);

            if ($request->hasFile('image')) {
                $image = ImageUploader::uploadAutoResize($request->file('image'), 'uploads/articles/images');
                $validated['image_path'] = $image['path'].'/'.$image['filename'];
            }

            $article->update($validated);

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article was successfully updated.');

            return redirect()->route('portal.articles.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back()->withInput();
        }
    }

    public function restore($id)
    {
        $article = Article::ownedBy(auth('web')->id())->onlyTrashed()->findOrFail($id);

        try {
            $article->restore();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article was successfully restored.');

            return redirect()->route('portal.articles.index', ['trashed' => 1]);
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        $article = Article::ownedBy(auth('web')->id())->findOrFail($id);

        try {
            $article->delete();
            $title = $article->title ?: 'Article';

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', "$title was successfully deleted. ");

            return redirect()->route('portal.articles.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back();
        }
    }
}

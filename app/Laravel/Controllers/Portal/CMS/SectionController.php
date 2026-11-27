<?php

namespace App\Laravel\Controllers\Portal\CMS;

use App\Laravel\Controllers\Portal\MainController;
use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\PageSection;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\SectionMoveRequest;
use App\Laravel\Requests\Portal\SectionStoreRequest;
use App\Laravel\Requests\Portal\SectionUpdateRequest;
use App\Laravel\Services\ImageUploader;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SectionController extends MainController
{
    public function store(SectionStoreRequest $request, string $page)
    {
        $page = $this->currentPage($page);

        $variants = PageSection::variants($request->input('type'));
        $variant = isset($variants[$page->slug]) ? $page->slug : array_key_first($variants);

        $section = $page->sections()->create([
            'type' => $request->input('type'),
            'content' => ['variant' => $variant],
            'position' => (($page->sections()->max('position') ?? -1) + 1),
            'is_visible' => true,
        ]);

        return redirect()
            ->route('portal.cms.sections.edit', ['page' => $page->slug, 'section' => $section->id])
            ->with('success', 'Section added. Fill in the details below.');
    }

    public function edit(PageRequest $request, string $page, PageSection $section)
    {
        $page = $this->currentPage($page);
        $this->ensureSection($page, $section);

        $this->data['page'] = $page;
        $this->data['section'] = $section;
        $this->data['articles'] = Article::ownedBy(auth('web')->id())->latest()->get();
        $this->data['page_title'] = 'Edit '.PageSection::definition($section->type)['label'];

        return view(PageSection::formView($section->type), $this->data);
    }

    public function update(SectionUpdateRequest $request, string $page, PageSection $section)
    {
        $page = $this->currentPage($page);
        $this->ensureSection($page, $section);

        $content = [
            'variant' => $request->input('variant'),
            'article_id' => $request->input('article_id'),
            'title' => $request->input('title'),
            'category' => $request->input('category'),
            'deck' => $request->input('deck'),
            'cta_label' => $request->input('cta_label'),
            'url' => $request->input('url'),
        ] + Arr::except($request->safe()->all(), [
            'variant',
            'article_id',
            'title',
            'category',
            'deck',
            'cta_label',
            'url',
            'image',
            'image_alt',
            'remove_image',
        ]);

        $section->content = $content;
        $section->is_visible = $request->boolean('is_visible');
        $section->image_alt = $request->input('image_alt');

        if ($request->boolean('remove_image')) {
            $this->deleteImage($section);
            $section->image_path = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteImage($section);

            $directory = $this->sectionDirectory($page, $section);
            $image = ImageUploader::uploadAutoResize($request->file('image'), $directory);

            $section->image_path = $image['path'].'/'.$image['filename'];

            if (blank($section->image_alt)) {
                $article = $content['article_id'] ? Article::find($content['article_id']) : null;
                $section->image_alt = filled($content['title']) ? $content['title'] : $article?->title;
            }
        }

        $section->save();

        return redirect()
            ->route('portal.cms.'.$page->slug)
            ->with('success', 'Section saved.');
    }

    public function destroy(PageRequest $request, string $page, PageSection $section)
    {
        $page = $this->currentPage($page);
        $this->ensureSection($page, $section);

        $this->deleteImage($section);
        $section->delete();

        return redirect()
            ->route('portal.cms.'.$page->slug)
            ->with('success', 'Section deleted.');
    }

    public function duplicate(PageRequest $request, string $page, PageSection $section)
    {
        $page = $this->currentPage($page);
        $this->ensureSection($page, $section);

        $copy = $section->replicate();
        $copy->image_path = null;
        $copy->position = ((int) $page->sections()->max('position')) + 1;
        $copy->save();

        if ($section->image_path && File::exists(public_path($section->image_path))) {
            $directory = $this->sectionDirectory($page, $copy);
            $filename = basename($section->image_path);

            File::ensureDirectoryExists(public_path($directory));
            File::copy(public_path($section->image_path), public_path($directory.'/'.$filename));

            $copy->image_path = $directory.'/'.$filename;
            $copy->save();
        }

        return redirect()
            ->route('portal.cms.'.$page->slug)
            ->with('success', 'Section duplicated.');
    }

    public function toggle(PageRequest $request, string $page, PageSection $section)
    {
        $page = $this->currentPage($page);
        $this->ensureSection($page, $section);

        $section->is_visible = ! $section->is_visible;
        $section->save();

        return redirect()
            ->route('portal.cms.'.$page->slug)
            ->with('success', $section->is_visible ? 'Section shown.' : 'Section hidden.');
    }

    public function move(SectionMoveRequest $request, string $page, PageSection $section)
    {
        $page = $this->currentPage($page);
        $this->ensureSection($page, $section);

        $sections = $page->sections()->ordered()->get();
        $index = $sections->search(fn (PageSection $item) => $item->id === $section->id);
        $swapIndex = $request->input('direction') === 'up' ? $index - 1 : $index + 1;

        if ($index === false || ! isset($sections[$swapIndex])) {
            return redirect()->route('portal.cms.'.$page->slug);
        }

        DB::transaction(function () use ($section, $sections, $swapIndex) {
            $other = $sections[$swapIndex];
            $position = $section->position;

            $section->position = $other->position;
            $other->position = $position;

            $section->save();
            $other->save();
        });

        return redirect()
            ->route('portal.cms.'.$page->slug)
            ->with('success', 'Section order updated.');
    }

    protected function ensureSection(Page $page, PageSection $section): void
    {
        abort_unless($section->page_id === $page->id, 404);
    }

    protected function sectionDirectory(Page $page, PageSection $section): string
    {
        return $page->user_id
            ? "uploads/users/{$page->user_id}/sections/{$section->id}"
            : "uploads/demo/sections/{$section->id}";
    }

    protected function deleteImage(PageSection $section): void
    {
        if (! $section->image_path) {
            return;
        }

        $relativeDirectory = dirname($section->image_path);

        if ($relativeDirectory === '.' || $relativeDirectory === '') {
            File::delete(public_path($section->image_path));

            return;
        }

        $directory = public_path($relativeDirectory);

        if (File::isDirectory($directory)) {
            File::deleteDirectory($directory);

            return;
        }

        File::delete(public_path($section->image_path));
    }
}

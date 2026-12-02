<?php

namespace App\Laravel\Controllers\BackOffice\CMS;

use App\Laravel\Controllers\BackOffice\MainController;
use App\Laravel\Models\Page;
use App\Laravel\Models\PageSection;
use App\Laravel\Requests\BackOffice\CmsSectionRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Services\ImageUploader;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class SectionController extends MainController
{
    public function store(CmsSectionRequest $request, string $page)
    {
        $page = $this->find_page($page);

        DB::beginTransaction();
        try {
            $content = $this->content($request);

            $section = $page->sections()->create([
                'type' => $request->input('type'),
                'content' => $content,
                'image_path' => $this->uploaded_image($request),
                'image_alt' => trim((string) $request->input('image_alt')),
                'position' => ((int) $page->sections()->max('position')) + 1,
                'is_visible' => true,
            ]);

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', PageSection::definition($section->type)['label'].' section was added.');

            return redirect()->route('backoffice.cms.pages.edit', [
                'page' => $page->slug,
                'section' => $section->id,
            ]);
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to add the section. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function update(CmsSectionRequest $request, PageSection $section)
    {
        $page = $this->find_page($section->page->slug);

        DB::beginTransaction();
        try {
            $section->content = $this->content($request);
            $section->image_alt = trim((string) $request->input('image_alt'));
            $section->is_visible = $request->boolean('is_visible');

            if ($request->boolean('remove_image')) {
                $section->image_path = null;
            }

            if ($image = $this->uploaded_image($request)) {
                $section->image_path = $image;
            }

            $section->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Section was successfully updated.');

            return redirect()->route('backoffice.cms.pages.edit', [
                'page' => $page->slug,
                'section' => $section->id,
            ]);
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update the section. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function destroy(PageRequest $request, PageSection $section)
    {
        $page = $this->find_page($section->page->slug);

        DB::beginTransaction();

        try {
            $section->delete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Section was removed.');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to remove the section. Please try again.');
        }

        return redirect()->route('backoffice.cms.pages.edit', $page->slug);
    }

    public function reorder(PageRequest $request, string $page)
    {
        $page = $this->find_page($page);

        $data = $request->validate([
            'positions' => 'required|array',
            'positions.*' => [
                'integer',
                Rule::exists('page_sections', 'id')->where('page_id', $page->id),
            ],
        ]);

        DB::beginTransaction();

        try {
            foreach ($data['positions'] as $position => $id) {
                $page->sections()->whereKey($id)->update(['position' => $position]);
            }

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unable to reorder the sections. Please try again.',
                ], 500);
            }

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to reorder the sections. Please try again.');

            return redirect()->back();
        }

        if ($request->expectsJson()) {
            return response()->json(['status' => true]);
        }

        return redirect()->route('backoffice.cms.pages.edit', $page->slug);
    }

    private function find_page(string $slug): Page
    {
        abort_unless(array_key_exists($slug, Page::SITE_PAGES), 404);

        return Page::where('slug', $slug)->firstOrFail();
    }

    private function content(CmsSectionRequest $request): array
    {
        $content = $request->validated('content') ?? [];

        if ($request->input('type') === 'hero') {
            $content['actions'] = $this->actions((string) $request->input('actions_text'));
        }

        return array_map(fn ($value) => is_string($value) ? trim($value) : $value, $content);
    }

    private function actions(string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text))
            ->map(function (string $line) {
                [$label, $url, $style] = array_pad(array_map('trim', explode('|', $line, 3)), 3, '');

                if ($label === '' || $url === '') {
                    return null;
                }

                return [
                    'label' => $label,
                    'url' => $url,
                    'style' => in_array($style, ['primary', 'outline', 'link'], true) ? $style : 'outline',
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    private function uploaded_image(CmsSectionRequest $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $image = ImageUploader::upload($request->file('image'), 'uploads/sections');

        if (! isset($image['directory'], $image['filename'])) {
            return null;
        }

        return rtrim($image['directory'], '/').'/'.$image['filename'];
    }
}

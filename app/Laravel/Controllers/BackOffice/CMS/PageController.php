<?php

namespace App\Laravel\Controllers\BackOffice\CMS;

use App\Laravel\Controllers\BackOffice\MainController;
use App\Laravel\Models\Page;
use App\Laravel\Models\PageSection;
use App\Laravel\Requests\BackOffice\CmsPageRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use Throwable;

class PageController extends MainController
{
    public function edit(PageRequest $request, string $page)
    {
        abort_unless(array_key_exists($page, Page::SITE_PAGES), 404);

        $page = Page::where('slug', $page)->firstOrFail();

        $this->data['page_title'] = 'Edit '.Page::SITE_PAGES[$page->slug];
        $this->data['page'] = $page;
        $this->data['sections'] = $page->sections;
        $this->data['section_types'] = PageSection::options();
        $this->data['site_pages'] = Page::SITE_PAGES;
        $this->data['public_url'] = route('web.'.$page->slug);

        return view('backoffice.cms.pages.form', $this->data);
    }

    public function update(CmsPageRequest $request, string $page)
    {
        $page = Page::where('slug', '=', $page)->firstOrFail();
        DB::beginTransaction();

        try {
            $page->title = $request->input('title');
            $page->seo_title = $request->input('seo_title');
            $page->seo_description = $request->input('seo_description');
            $page->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', Page::SITE_PAGES[$page->slug].' page was successfully updated.');

            return redirect()->route('backoffice.cms.pages.edit', $page->slug);
        } catch (Throwable $exception) {
            DB::rollBack();

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update the page. Please try again.');

            return redirect()->back()->withInput();
        }
    }
}

<?php

namespace App\Laravel\Controllers\BackOffice\CMS;

use App\Laravel\Controllers\BackOffice\MainController;
use App\Laravel\Models\Setting;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\BackOffice\CmsSettingRequest;
use Illuminate\Support\Facades\DB;
use Throwable;

class SettingController extends MainController
{
    public function edit(PageRequest $request)
    {
        $site = Setting::site();

        $this->data['page_title'] = 'Site settings';
        $this->data['site'] = $site;
        $this->data['navigation_text'] = Setting::links_to_lines($site['navigation']);
        $this->data['footer_links_text'] = Setting::links_to_lines($site['footer_links']);
        $this->data['social_links_text'] = Setting::links_to_lines($site['social_links']);

        return view('backoffice.cms.settings', $this->data);
    }

    public function update(CmsSettingRequest $request)
    {
        $data = $request->validated();

        $site = [
            'name' => $data['name'],
            'tagline' => $data['tagline'] ?? '',
            'description' => $data['description'] ?? '',
            'logo_url' => $data['logo_url'] ?? '',
            'logo_alt' => $data['logo_alt'] ?? '',
            'favicon_url' => $data['favicon_url'] ?? '',
            'seo_title' => $data['seo_title'] ?? '',
            'seo_description' => $data['seo_description'] ?? '',
            'navigation' => Setting::lines_to_links($data['navigation_text'] ?? ''),
            'footer_text' => $data['footer_text'] ?? '',
            'footer_links' => Setting::lines_to_links($data['footer_links_text'] ?? ''),
            'social_links' => Setting::lines_to_links($data['social_links_text'] ?? ''),
            'contact' => [
                'email' => $data['contact']['email'] ?? '',
                'phone' => $data['contact']['phone'] ?? '',
                'address' => $data['contact']['address'] ?? '',
                'hours' => $data['contact']['hours'] ?? '',
            ],
            'copyright' => $data['copyright'] ?? '',
        ];

        try {
            DB::beginTransaction();
            Setting::set('site', $site);
            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Site settings were successfully updated.');

            return redirect()->route('backoffice.cms.settings.edit');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to save the settings. Please try again.');

            return redirect()->back()->withInput();
        }
    }
}

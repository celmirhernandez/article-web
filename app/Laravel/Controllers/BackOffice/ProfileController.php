<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Requests\BackOffice\AdminProfileUpdateRequest;
use App\Laravel\Requests\BackOffice\PasswordUpdateRequest;
use App\Laravel\Requests\PageRequest;

class ProfileController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Profile';
        $this->data['user'] = auth('admin')->user();

        return view('backoffice.profile', $this->data);
    }

    public function update_profile(AdminProfileUpdateRequest $request)
    {
        $admin = auth('admin')->user();

        try {
            $admin->name = $request->input('name');
            $admin->username = $request->input('username');
            $admin->email = $request->input('email');

            $admin->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your profile has been updated.');

            return redirect()->route('backoffice.profile.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your profile. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function update_password(PasswordUpdateRequest $request)
    {
        $admin = auth('admin')->user();

        try {
            $admin->password = $request->input('password');
            $admin->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your password has been updated.');

            return redirect()->route('backoffice.profile.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your password. Please try again.');

            return redirect()->back();
        }
    }
}

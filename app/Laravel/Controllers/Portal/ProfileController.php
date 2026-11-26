<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\PasswordUpdateRequest;
use App\Laravel\Requests\Portal\PortalUpdateRequest;

class ProfileController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Dashboard';

        return view('portal.index', $this->data);
    }

    public function profile(PageRequest $request)
    {
        $this->data['user'] = auth('web')->user();

        return view('portal.profile', $this->data);
    }

    public function update_profile(PortalUpdateRequest $request)
    {
        $user = auth('web')->user();

        try {
            $user->name = $request->input('name');
            $user->username = $request->input('username');
            $user->email = $request->input('email');
            $user->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your profile has been updated.');

            return redirect()->route('portal.profile.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your profile. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function update_password(PasswordUpdateRequest $request)
    {
        $user = auth('web')->user();

        try {
            $user->password = $request->input('password');
            $user->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your password has been updated.');

            return redirect()->route('portal.profile.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your password. Please try again.');

            return redirect()->back()->withInput();
        }
    }
}

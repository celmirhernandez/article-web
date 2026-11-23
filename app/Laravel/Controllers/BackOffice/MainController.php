<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Requests\BackOffice\AdminProfileUpdateRequest;
use App\Laravel\Requests\PageRequest;

class MainController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Admin';
        $this->data['website_name'] = 'The Blogs';
    }

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Dashboard';

        return view('backoffice.index', $this->data);
    }

    public function profile(PageRequest $request)
    {
        $this->data['page_title'] = 'Profile';
        $this->data['user'] = auth('admin')->user();

        return view('backoffice.profile', $this->data);
    }

    public function updateProfile(AdminProfileUpdateRequest $request)
    {
        $admin = auth('admin')->user();

        try {
            $admin->name = $request->input('name');
            $admin->username = $request->input('username');
            $admin->email = $request->input('email');

            if (filled($validated['password'] ?? null)) {
                $admin->password = $request->input('password');
            }

            $admin->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your profile has been updated.');

            return redirect()->route('backoffice.profile');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your profile. Please try again.');

            return redirect()->back();
        }
    }
}

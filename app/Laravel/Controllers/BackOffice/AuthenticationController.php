<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Requests\BackOffice\PortalAuthRequest;
use App\Laravel\Requests\PageRequest;

class AuthenticationController extends MainController
{
    public function login(PageRequest $request)
    {
        $this->data['page_title'] = 'Sign In';

        return view('backoffice.auth.login', $this->data);
    }

    public function authenticate(PortalAuthRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (! auth('admin')->attempt($credentials, $request->boolean('remember'))) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Invalid account credentials.');

            return redirect()->back()->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Welcome back, '.auth('admin')->user()->name.'!');

        return redirect()->route('backoffice.index');
    }

    public function logout(PageRequest $request)
    {
        auth('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'You have been logged out.');

        return redirect()->route('backoffice.auth.login');
    }
}

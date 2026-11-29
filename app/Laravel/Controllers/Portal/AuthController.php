<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\PortalAuthRequest;

class AuthController extends MainController
{
    public function __construct()
    {
        $this->data = ['website_name' => 'The Blogs'];
    }

    public function login(PageRequest $request)
    {
        $this->data['page_title'] = 'Sign In';

        return view('portal.auth.login', $this->data);
    }

    public function authenticate(PortalAuthRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (! auth('web')->attempt($credentials, $request->boolean('remember'))) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Invalid account credentials.');

            return redirect()->back()->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Welcome back, '.auth('web')->user()->name.'!');

        return redirect()->intended(route('portal.index'));
    }

    public function logout(PageRequest $request)
    {
        auth('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'You have been logged out.');

        return redirect()->route('portal.auth.login');
    }
}

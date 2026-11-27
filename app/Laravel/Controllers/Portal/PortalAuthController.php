<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\PortalAuthRequest;
use App\Laravel\Requests\Portal\PortalStoreRequest;
use Illuminate\Support\Facades\DB;

class PortalAuthController extends Controller
{
    public function __construct()
    {
        $this->data['website_name'] = 'The Blogs';
    }

    public function login(PageRequest $request)
    {
        $this->data['page_title'] = 'Sign In';

        return view('portal.auth.login', $this->data);
    }

    public function register(PageRequest $request)
    {
        $this->data['page_title'] = 'Create Account';

        return view('portal.auth.register', $this->data);
    }

    public function authenticate(PortalAuthRequest $request)
    {
        $credentials = $request->safe()->only('email', 'password');

        if (! auth('web')->attempt($credentials)) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Invalid Credentials. Please try again.');

            return redirect()->back()->withInput($request->only('email'));
        }

        $request->session()->regenerate(true);
        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Authentication Successful. Welcome back!');

        return redirect()->route('portal.home');
    }

    public function store(PortalStoreRequest $request)
    {

        DB::beginTransaction();

        try {
            $user = new User;
            $user->email = strtolower($request->input('email'));
            $user->password = $request->input('password');
            $user->name = strtoupper($request->input('name'));
            $user->username = $request->input('username');
            $user->save();

            $user->provisionPages();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'You have been successfully registered. Please login to continue');

            return redirect()->route('portal.auth.login');
        } catch (\Exception $e) {
            DB::rollBack();

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Registration failed. Please try again.');

            return redirect()->back()->withInput();
        }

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

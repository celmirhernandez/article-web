<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\PortalCreateRequest;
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

    public function authenticate(PageRequest $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'password.required' => 'Password is required.',
        ]);

        if (! auth('web')->attempt($credentials, $request->boolean('remember'))) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Invalid credentials. Please try again.');

            return redirect()->back()->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Successfully logged in. Welcome back!');

        return redirect()->route('portal.home');
    }

    public function store(PortalCreateRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            $user = new User;
            $user->email = strtolower($validated['email']);
            $user->password = $validated['password'];
            $user->name = $validated['name'];
            $user->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Registration failed. Please try again.');

            return redirect()->back()->withInput();
        }

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'You have been successfully registered. Please login to continue');

        return redirect()->route('portal.auth.login');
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

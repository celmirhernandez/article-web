<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\BackOffice\AdminCreateRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class AdminAuthController extends Controller
{
    public function __construct()
    {
        $this->data['website_name'] = 'Admin Portal';
    }

    public function login(PageRequest $request)
    {
        $this->data['page_title'] = 'Sign In';
        $this->data['page_lead'] = 'Manage User and Administrator Accounts';

        return view('backoffice.auth.login', $this->data);
    }

    public function register(PageRequest $request)
    {
        $this->data['page_title'] = 'Sign Up';
        $this->data['page_lead'] = 'Create an Admin Account';

        return view('backoffice.auth.register', $this->data);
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

        if (! auth('admin')->attempt($credentials)) {

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Invalid credentials. Please try again.');

            return redirect()->back();
        } else {
            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully logged in. Welcome back!');

            return redirect()->route('backoffice.index');
        }
    }

    public function store(AdminCreateRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            $admin = new Admin;
            $admin->username = strtolower($validated['username']);
            $admin->email = strtolower($validated['email']);
            $admin->password = $validated['password'];
            $admin->name = $validated['name'];
            $admin->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Registration failed. Please try again.');

            return redirect()->back()->withInput();
        }

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'You have been successfully registered. Please login to continue');

        return redirect()->route('backoffice.auth.login');
    }

    public function logout(PageRequest $request)
    {
        auth('admin')->logout();
        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Log out successfully. Session closed.');

        return redirect()->route('backoffice.auth.login');
    }
}

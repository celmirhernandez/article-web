<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class AdminAuthController extends MainController
{
    public function login(PageRequest $request)
    {
        $this->data['page_title'] = 'Admin | Login';

        return view('backoffice.auth.login', $this->data);
    }

    public function register(PageRequest $request)
    {
        return view('backoffice.auth.register', $this->data);
    }

    // ==============================================================================
    public function authenticate(PageRequest $request)
    {
        $credentials = $request->only('email', 'password');
        /* dd($credentials); */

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

    public function store(PageRequest $request)
    {
        DB::beginTransaction();

        try {
            $admin = new Admin;
            $admin->username = strtolower($request->input('username'));
            $admin->email = strtolower($request->input('email'));
            $admin->password = strtolower($request->input('password'));
            $admin->name = strtolower($request->input('name'));
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'You have been successfully registered. Please login to continue');

            return redirect()->route('backoffice.auth.login');
        } catch (\Exception $e) {

        }
    }
}

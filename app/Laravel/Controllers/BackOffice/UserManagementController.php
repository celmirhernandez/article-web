<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Models\User;
use App\Laravel\Requests\BackOffice\PasswordUpdateRequest;
use App\Laravel\Requests\BackOffice\UserCreateRequest;
use App\Laravel\Requests\BackOffice\UserUpdateRequest;
use App\Laravel\Requests\PageRequest;

class UserManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'User Accounts Manager';
    }

    public function index(PageRequest $request)
    {
        $this->data['show_deleted'] = $request->boolean('trashed');

        $this->data['records'] = $this->data['show_deleted']
            ? User::onlyTrashed()->paginate(10)->withQueryString()
            : User::paginate(10)->withQueryString();

        return view('backoffice.user-management.index', $this->data);
    }

    /* public function create(PageRequest $request)
    {
        $this->data['page_title'] = 'Create User';

        return view('backoffice.user-management.create', $this->data);
    } */

    public function show(PageRequest $request, $id = null)
    {
        $this->data['page_title'] = 'User Details';
        $this->data['record'] = User::findOrFail($id);

        return view('backoffice.user-management.show', $this->data);
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['page_title'] = 'Edit User';
        $this->data['record'] = User::findOrFail($id);

        return view('backoffice.user-management.edit', $this->data);
    }

    /* public function store(UserCreateRequest $request)
    {
        $validated = $request->validated();

        try {
            $user = new User;
            $user->name = strtoupper($validated['name']);
            $user->email = strtolower($validated['email']);
            $user->password = $validated['password'];
            $user->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully created.');

            return redirect()->route('backoffice.users.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back()->withInput();
        }
    } */

    public function update(UserUpdateRequest $request, $id = null)
    {
        try {
            $user = User::findOrFail($id);
            $user->name = $request->input('name');
            $user->username = $request->input('username');
            $user->email = $request->input('email');
            $user->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully updated.');

            return redirect()->route('backoffice.users.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back()->withInput();
        }
    }

    public function update_password(PasswordUpdateRequest $request, $id = null)
    {
        try {
            $user = User::findOrFail($id);
            $user->password = $request->input('password');
            $user->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User password was successfully updated.');

            return redirect()->route('backoffice.users.edit', $user->id);
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back()->withInput();
        }
    }

    public function restore($id)
    {
        try {
            $user = User::onlyTrashed()->findOrFail($id);
            $user->restore();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully restored.');

            return redirect()->route('backoffice.users.index', ['trashed' => 1]);
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        try {
            $user->delete();
            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', "$user->username was successfully deleted. ");

            return redirect()->route('backoffice.users.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back();
        }
    }
}

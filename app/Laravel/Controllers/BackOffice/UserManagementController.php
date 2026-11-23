<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Models\User;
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
        $this->data['records'] = User::paginate(10);

        return view('backoffice.user-management.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        $this->data['page_title'] = 'Create User';

        return view('backoffice.user-management.create', $this->data);
    }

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

    public function store(UserCreateRequest $request)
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
    }

    public function update(UserUpdateRequest $request, $id = null)
    {
        $validated = $request->validated();

        try {
            $user = User::findOrFail($id);
            $user->name = $validated['name'];
            $user->email = strtolower($validated['email']);

            if (filled($validated['password'] ?? null)) {
                $user->password = $validated['password'];
            }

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

    public function destroy($id)
    {
        if ($id === auth()->id()) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Error. Cannot delete your own account');
        }
        $user = User::findOrFail($id);

        try {
            $user->delete();
            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', "$user->get('username') was successfully deleted. ");

            return redirect()->route('backoffice.users.index');
        } catch (\Exception $e) {
            dd($e->getMessage());
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back();
        }
    }
}

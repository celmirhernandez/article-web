<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\BackOffice\AdminUpdateRequest;
use App\Laravel\Requests\BackOffice\PasswordUpdateRequest;
use App\Laravel\Requests\PageRequest;

class AdminManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Administrator Accounts Manager';
    }

    public function index(PageRequest $request)
    {
        $this->data['show_deleted'] = $request->boolean('trashed');

        $this->data['records'] = $this->data['show_deleted']
            ? Admin::onlyTrashed()->paginate(10)->withQueryString()
            : Admin::whereKeyNot(auth('admin')->id())->paginate(10)->withQueryString();

        return view('backoffice.admin-management.index', $this->data);
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['page_title'] = 'Edit Administrator';
        $this->data['record'] = Admin::findOrFail($id);

        return view('backoffice.admin-management.edit', $this->data);
    }

    public function show(PageRequest $request, $id = null)
    {
        $this->data['page_title'] = 'Administrator Details';
        $this->data['record'] = Admin::findOrFail($id);

        return view('backoffice.admin-management.show', $this->data);
    }

    public function update(AdminUpdateRequest $request, $id = null)
    {
        try {
            $admin = Admin::findOrFail($id);
            $admin->name = $request->input('name');
            $admin->username = $request->input('username');
            $admin->email = $request->input('email');
            $admin->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Administrator was successfully updated.');

            return redirect()->route('backoffice.admins.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back()->withInput();
        }
    }

    public function update_password(PasswordUpdateRequest $request, $id = null)
    {
        try {
            $admin = Admin::findOrFail($id);
            $admin->password = $request->input('password');
            $admin->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Administrator password was successfully updated.');

            return redirect()->route('backoffice.admins.edit', $admin->id);
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back()->withInput();
        }
    }

    public function restore($id)
    {
        try {
            $admin = Admin::onlyTrashed()->findOrFail($id);
            $admin->restore();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Administrator was successfully restored.');

            return redirect()->route('backoffice.admins.index', ['trashed' => 1]);
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        if ((int) $id === (int) auth('admin')->id()) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Error. Cannot delete your own account');

            return redirect()->back();
        }

        $admin = Admin::findOrFail($id);

        try {
            $admin->delete();
            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', "$admin->username was successfully deleted. ");

            return redirect()->route('backoffice.admins.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->back();
        }

    }
}

<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\BackOffice\AdminCreateRequest;
use App\Laravel\Requests\BackOffice\AdminUpdateRequest;
use App\Laravel\Requests\PageRequest;

class AdminManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Administrator Accounts Manager';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Admin::paginate(10);

        return view('backoffice.admin-management.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        $this->data['page_title'] = 'Create Administrator';

        return view('backoffice.admin-management.create', $this->data);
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

    public function store(AdminCreateRequest $request)
    {
        $validated = $request->validated();

        try {
            $admin = new Admin;
            $admin->name = $validated['name'];
            $admin->username = strtolower($validated['username']);
            $admin->email = strtolower($validated['email']);
            $admin->password = $validated['password'];
            $admin->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Administrator was successfully created.');

            return redirect()->route('backoffice.admins.index');
        } catch (\Exception $e) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server Error. Try again later.');

            return redirect()->route('backoffice.admins.create')->withInput();
        }
    }

    public function update(AdminUpdateRequest $request, $id = null)
    {
        $validated = $request->validated();

        try {
            $admin = Admin::findOrFail($id);
            $admin->name = $validated['name'];
            $admin->username = strtolower($validated['username']);
            $admin->email = strtolower($validated['email']);

            if (filled($validated['password'] ?? null)) {
                $admin->password = $validated['password'];
            }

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
}

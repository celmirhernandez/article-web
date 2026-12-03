<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\BackOffice\AdminsRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use Throwable;

class AdminController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Administrators';
        $this->data['show_deleted'] = $request->boolean('trashed');

        $query = Admin::query();

        if ($this->data['show_deleted']) {
            $query->onlyTrashed();
        }

        $this->data['admins'] = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('backoffice.admins.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        $this->data['page_title'] = 'Create administrator';

        return view('backoffice.admins.create', $this->data);
    }

    public function show(PageRequest $request, $id)
    {
        $this->data['page_title'] = 'Administrator details';
        $this->data['admin'] = Admin::withTrashed()->findOrFail($id);

        return view('backoffice.admins.show', $this->data);
    }

    public function store(AdminsRequest $request)
    {
        DB::beginTransaction();
        try {
            $admin = new Admin;
            $admin->name = $request->input('name');
            $admin->email = $request->input('email');
            $admin->password = $request->input('password');
            $admin->save();

            if ($request->hasFile('avatar')) {
                $admin->storeAvatar($request->file('avatar'));
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Administrator was successfully created.');

            return redirect()->route('backoffice.admins.index');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to create the administrator. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function update(AdminsRequest $request, $id)
    {
        $admin = Admin::findOrFail($id);

        DB::beginTransaction();

        try {
            $admin->name = $request->input('name');
            $admin->email = $request->input('email');

            if ($request->filled('password')) {
                $admin->password = $request->input('password');
            }

            $admin->save();

            if ($request->hasFile('avatar')) {
                $admin->storeAvatar($request->file('avatar'));
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Administrator was successfully updated.');

            return redirect()->route('backoffice.admins.show', $admin->id);
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update the administrator. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function destroy(PageRequest $request, $id)
    {
        $admin = Admin::findOrFail($id);

        if ((int) auth('admin')->id() === (int) $admin->id) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'You cannot archive the account you are signed in with.');

            return redirect()->route('backoffice.admins.show', $admin->id);
        }

        DB::beginTransaction();

        try {
            $admin->delete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Administrator was successfully archived.');

            return redirect()->route('backoffice.admins.index');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to archive the administrator. Please try again.');

            return redirect()->back();
        }
    }

    public function restore(PageRequest $request, $id)
    {
        $admin = Admin::onlyTrashed()->findOrFail($id);

        DB::beginTransaction();

        try {
            $admin->restore();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Administrator was successfully restored.');

            return redirect()->route('backoffice.admins.index', ['trashed' => 1]);
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to restore the administrator. Please try again.');

            return redirect()->back();
        }
    }
}

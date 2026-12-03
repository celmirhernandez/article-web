<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Models\User;
use App\Laravel\Requests\BackOffice\UsersRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use Throwable;

class UserController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Users';
        $this->data['show_deleted'] = $request->boolean('trashed');

        $query = User::query();

        if ($this->data['show_deleted']) {
            $query->onlyTrashed();
        }

        $this->data['users'] = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('backoffice.users.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        $this->data['page_title'] = 'Create user';

        return view('backoffice.users.create', $this->data);
    }

    public function show(PageRequest $request, $id)
    {
        $this->data['page_title'] = 'User details';
        $this->data['user'] = User::withTrashed()->findOrFail($id);

        return view('backoffice.users.show', $this->data);
    }

    public function store(UsersRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = new User;
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->password = $request->input('password');
            $user->save();

            if ($request->hasFile('avatar')) {
                $user->storeAvatar($request->file('avatar'));
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully created.');

            return redirect()->route('backoffice.users.index');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to create the user. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function update(UsersRequest $request, $id)
    {
        $user = User::findOrFail($id);

        DB::beginTransaction();

        try {
            $user->name = $request->input('name');
            $user->email = $request->input('email');

            if ($request->filled('password')) {
                $user->password = $request->input('password');
            }

            $user->save();

            if ($request->hasFile('avatar')) {
                $user->storeAvatar($request->file('avatar'));
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully updated.');

            return redirect()->route('backoffice.users.show', $user->id);
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update the user. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function destroy(PageRequest $request, $id)
    {
        $user = User::findOrFail($id);

        DB::beginTransaction();

        try {
            $user->delete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully archived.');

            return redirect()->route('backoffice.users.index');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to archive the user. Please try again.');

            return redirect()->back();
        }
    }

    public function restore(PageRequest $request, $id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        DB::beginTransaction();

        try {
            $user->restore();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully restored.');

            return redirect()->route('backoffice.users.index', ['trashed' => 1]);
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to restore the user. Please try again.');

            return redirect()->back();
        }
    }
}

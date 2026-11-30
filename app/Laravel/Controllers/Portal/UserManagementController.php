<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\UserManagementRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class UserManagementController extends MainController
{
    public function list(PageRequest $request)
    {
        $this->data['page_title'] = 'Users';
        $this->data['show_deleted'] = $request->boolean('trashed');

        $query = User::query()->where('id', '!=', auth('web')->id());

        if ($this->data['show_deleted']) {
            $query->onlyTrashed();
        }

        $this->data['users'] = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('portal.users.index', $this->data);
    }

    public function create()
    {
        $this->data['page_title'] = 'Create user';
        $this->data['roles'] = ['user', 'admin'];

        return view('portal.users.create', $this->data);
    }

    public function show($id)
    {
        $user = User::withTrashed()->findOrFail($id);

        $this->data['page_title'] = 'User details';
        $this->data['user'] = $user;
        $this->data['roles'] = ['user', 'admin'];

        if ($user->trashed()) {
            $this->data['purge'] = $this->purgeSummary($user);
        }

        return view('portal.users.show', $this->data);
    }

    public function store(UserManagementRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = new User;
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->password = $request->input('password');
            $user->role = $request->input('role', 'user');
            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully created.');

            return redirect()->route('portal.users.list');
        } catch (Throwable $exception) {
            DB::rollBack();
            Log::error('User creation failed.', ['error' => $exception->getMessage()]);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to create the user. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function update(UserManagementRequest $request, $id)
    {
        $user = User::findOrFail($id);

        $newRole = $request->input('role', $user->role);

        DB::beginTransaction();

        if ($newRole !== $user->role) {
            if ((int) $user->id === (int) auth('web')->id() && $newRole !== 'admin') {
                session()->flash('notification-status', 'danger');
                session()->flash('notification-msg', 'You cannot remove your own administrator role.');

                return redirect()->route('portal.users.show', $user->id);
            }

            if ($user->role === 'admin' && $newRole !== 'admin'
                && ! User::where('role', 'admin')->where('id', '!=', $user->id)->exists()) {
                session()->flash('notification-status', 'danger');
                session()->flash('notification-msg', 'The last administrator cannot be demoted.');

                return redirect()->route('portal.users.show', $user->id);
            }
        }

        try {
            $user->name = $request->input('name');
            $user->email = $request->input('email');

            if ($request->filled('password')) {
                $user->password = $request->input('password');
            }

            $user->role = $newRole;
            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully updated.');

            return redirect()->route('portal.users.show', $user->id);
        } catch (Throwable $exception) {
            DB::rollBack();
            Log::error('User update failed.', [
                'user_id' => $id,
                'error' => $exception->getMessage(),
            ]);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update the user. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ((int) $user->id === (int) auth('web')->id()) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'You cannot archive your own account.');

            return redirect()->route('portal.users.show', $user->id);
        }

        try {
            $user->delete();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully archived.');

            return redirect()->route('portal.users.list');
        } catch (Throwable $exception) {
            Log::error('User archive failed.', [
                'user_id' => $id,
                'error' => $exception->getMessage(),
            ]);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to archive the user. Please try again.');

            return redirect()->back();
        }
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        DB::beginTransaction();
        try {
            $user->restore();

            DB::commit();
            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User was successfully restored.');

            return redirect()->route('portal.users.list', ['trashed' => 1]);
        } catch (Throwable $exception) {
            DB::rollBack();
            Log::error('User restore failed.', [
                'user_id' => $id,
                'error' => $exception->getMessage(),
            ]);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to restore the user. Please try again.');

            return redirect()->back();
        }
    }
}

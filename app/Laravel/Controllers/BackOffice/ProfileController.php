<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Requests\BackOffice\PasswordRequest;
use App\Laravel\Requests\BackOffice\ProfileRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProfileController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Profile';
        $this->data['user'] = auth('admin')->user();

        return view('backoffice.profile', $this->data);
    }

    public function update(ProfileRequest $request)
    {
        $user = auth('admin')->user();

        DB::beginTransaction();

        try {
            $user->update($request->only(['name', 'email']));

            if ($request->hasFile('avatar')) {
                $user->storeAvatar($request->file('avatar'));
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your profile has been updated.');

            return redirect()->route('backoffice.profile.index');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your profile. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function update_password(PasswordRequest $request)
    {
        $user = auth('admin')->user();

        DB::beginTransaction();

        try {
            $user->password = $request->input('password');
            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your password has been updated.');

            return redirect()->route('backoffice.profile.index');
        } catch (Throwable $exception) {
            DB::rollBack();
            report($exception);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your password. Please try again.');

            return redirect()->back();
        }
    }
}

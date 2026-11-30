<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\PasswordRequest;
use App\Laravel\Requests\Portal\ProfileRequest;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProfileController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Profile';
        $this->data['user'] = auth('web')->user();

        return view('portal.profile', $this->data);
    }

    public function update(ProfileRequest $request)
    {
        $user = auth('web')->user();

        try {
            $user->update($request->safe()->only(['name', 'email']));

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your profile has been updated.');

            return redirect()->route('portal.profile.index');
        } catch (Throwable $exception) {
            Log::error('Profile update failed.', [
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your profile. Please try again.');

            return redirect()->back()->withInput();
        }
    }

    public function update_password(PasswordRequest $request)
    {
        $user = auth('web')->user();

        try {
            $user->password = $request->validated('password');
            $user->save();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your password has been updated.');

            return redirect()->route('portal.profile.index');
        } catch (Throwable $exception) {
            Log::error('Password update failed.', [
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);

            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your password. Please try again.');

            return redirect()->back();
        }
    }
}

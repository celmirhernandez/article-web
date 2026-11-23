<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\PortalUpdateRequest;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Member Portal';
        $this->data['website_name'] = 'The Blogs';
    }

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Dashboard';

        return view('portal.index', $this->data);
    }

    public function profile(PageRequest $request)
    {
        $this->data['user'] = auth('web')->user();

        return view('portal.profile', $this->data);
    }

    public function update_profile(PortalUpdateRequest $request)
    {
        $user = auth('web')->user();
        DB::beginTransaction();
        try {
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            /* dd($validated['current_password']); */

            if (filled($request->input('password') ?? null)) {
                $user->password = $request->input('password');
            }

            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your profile has been updated.');

            return redirect()->route('portal.profile');
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollBack();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Unable to update your profile. Please try again.');

            return redirect()->back();
        }
    }
}

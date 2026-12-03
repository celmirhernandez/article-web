<?php

namespace App\Laravel\Controllers\Api\User;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Requests\Api\PasswordRequest;
use App\Laravel\Requests\Api\ProfileRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\{TransformerManager, UserTransformer};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = 'api';
    }

    public function show(PageRequest $request)
    {
        $user = auth($this->guard)->user();

        $this->response['status'] = true;
        $this->response['status_code'] = 'PROFILE_DETAIL';
        $this->response['msg'] = 'Profile information';
        $this->response['data'] = $this->transformer->transform($user, new UserTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function update(ProfileRequest $request)
    {
        $user = $request->user($this->guard);

        DB::beginTransaction();

        try {
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->save();

            if ($request->hasFile('avatar')) {
                $user->storeAvatar($request->file('avatar'));
            }

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'PROFILE_UPDATED';
            $this->response['msg'] = 'Profile was successfully updated.';
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function update_password(PasswordRequest $request)
    {
        $user = $request->user($this->guard);

        DB::beginTransaction();

        try {
            $user->password = $request->input('password');
            $user->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'PROFILE_PASSWORD_UPDATED';
            $this->response['msg'] = 'Password was successfully updated.';
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}

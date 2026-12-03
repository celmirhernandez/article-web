<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\User;
use App\Laravel\Requests\Api\Admin\UserRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\TransformerManager;
use App\Laravel\Transformers\UserTransformer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    use ResponseGenerator;

    protected $data;

    protected $guard;

    protected $response;

    protected $response_code;

    protected $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = 'admin_api';
    }

    public function index(PageRequest $request)
    {
        $per_page = $request->input('per_page', 10);

        $query = User::query();

        if ($request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $users = $query->orderBy('name')->paginate($per_page);

        $this->response['status'] = true;
        $this->response['status_code'] = 'USER_LIST';
        $this->response['msg'] = 'User list.';
        $this->response = array_merge($this->response, $this->response_pagination($users));
        $this->response['data'] = $this->transformer->transform($users, new UserTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $user = User::withTrashed()->find($id);

        if (! $user) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'USER_NOT_FOUND';
            $this->response['msg'] = 'User not found.';
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'USER_DETAIL';
        $this->response['msg'] = 'User details.';
        $this->response['data'] = $this->transformer->transform($user, new UserTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(UserRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => $request->input('password'),
            ]);

            if ($request->hasFile('avatar')) {
                $user->storeAvatar($request->file('avatar'));
            }

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'USER_CREATED';
            $this->response['msg'] = 'User was successfully created.';
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer, 'item');
            $this->response_code = 201;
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

    public function update(UserRequest $request, $id = null)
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

            $this->response['status'] = true;
            $this->response['status_code'] = 'USER_UPDATED';
            $this->response['msg'] = 'User was successfully updated.';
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

    public function destroy(PageRequest $request, $id = null)
    {
        $user = User::findOrFail($id);

        DB::beginTransaction();

        try {
            $user->delete();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'USER_ARCHIVED';
            $this->response['msg'] = 'User was successfully archived.';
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

    public function restore(PageRequest $request, $id = null)
    {
        $user = User::withTrashed()->findOrFail($id);

        DB::beginTransaction();

        try {
            $user->restore();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'USER_RESTORED';
            $this->response['msg'] = 'User was successfully restored.';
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
}

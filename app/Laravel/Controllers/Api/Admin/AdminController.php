<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Admin;
use App\Laravel\Requests\Api\Admin\AdminRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\AdminTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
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

        $query = Admin::query();

        if ($request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $admins = $query->orderBy('name')->paginate($per_page);

        $this->response['status'] = true;
        $this->response['status_code'] = 'ADMIN_LIST';
        $this->response['msg'] = 'Administrator list.';
        $this->response = array_merge($this->response, $this->response_pagination($admins));
        $this->response['data'] = $this->transformer->transform($admins, new AdminTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $admin = Admin::withTrashed()->find($id);

        if (! $admin) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'ADMIN_NOT_FOUND';
            $this->response['msg'] = 'Administrator not found.';
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'ADMIN_DETAIL';
        $this->response['msg'] = 'Administrator details.';
        $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(AdminRequest $request)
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

            $this->response['status'] = true;
            $this->response['status_code'] = 'ADMIN_CREATED';
            $this->response['msg'] = 'Administrator was successfully created.';
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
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

    public function update(AdminRequest $request, $id = null)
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

            $this->response['status'] = true;
            $this->response['status_code'] = 'ADMIN_UPDATED';
            $this->response['msg'] = 'Administrator was successfully updated.';
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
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
        $admin = Admin::findOrFail($id);

        if ((int) auth($this->guard)->id() === (int) $admin->id) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'CANNOT_ARCHIVE_SELF';
            $this->response['msg'] = 'You cannot archive the account you are signed in with.';
            $this->response_code = 403;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $admin->delete();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ADMIN_ARCHIVED';
            $this->response['msg'] = 'Administrator was successfully archived.';
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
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
        $admin = Admin::withTrashed()->findOrFail($id);

        DB::beginTransaction();

        try {
            $admin->restore();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ADMIN_RESTORED';
            $this->response['msg'] = 'Administrator was successfully restored.';
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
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

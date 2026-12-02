<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Requests\Api\ApiAuthRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\{AdminTransformer, TransformerManager};

class AuthenticationController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = 'admin_api';
        $this->response = [
            'msg' => 'Bad Request.',
            'status' => false,
            'status_code' => 'BAD_REQUEST',
        ];
        $this->response_code = 400;
    }

    public function login(ApiAuthRequest $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (! $token = auth($this->guard)->attempt($credentials)) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'UNAUTHORIZED';
            $this->response['msg'] = 'Invalid account credentials.';
            $this->response_code = 401;

            goto callback;
        }

        $admin = auth($this->guard)->user();

        $this->response['status'] = true;
        $this->response['status_code'] = 'LOGIN_SUCCESS';
        $this->response['msg'] = "Hi {$admin->name}!";
        $this->response['token'] = $token;
        $this->response['token_type'] = 'Bearer';
        $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function check_login(PageRequest $request)
    {
        $admin = auth($this->guard)->user();

        if (! $admin) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'UNAUTHORIZED';
            $this->response['msg'] = 'Invalid/Expired token. Do refresh token.';
            $this->response_code = 401;

            goto callback;
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'LOGIN_SUCCESS';
        $this->response['msg'] = "Welcome {$admin->name}!";
        $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function refresh_token(PageRequest $request)
    {
        try {
            $new_token = auth($this->guard)->refresh();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ACCESS_TOKEN_UPDATED';
            $this->response['msg'] = 'New access token assigned.';
            $this->response['token'] = $new_token;
            $this->response['token_type'] = 'Bearer';
            $this->response_code = 200;
        } catch (\Throwable $e) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'TOKEN_REFRESH_FAILED';
            $this->response['msg'] = 'Unable to refresh token. Please login again.';
            $this->response_code = 401;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function logout(PageRequest $request)
    {
        $admin = auth($this->guard)->user();

        if ($admin) {
            auth($this->guard)->logout(true);

            $this->response['status'] = true;
            $this->response['status_code'] = 'LOGOUT_SUCCESS';
            $this->response['msg'] = 'Session closed.';
            $this->response_code = 200;

            goto callback;
        }

        $this->response['status'] = false;
        $this->response['status_code'] = 'UNAUTHORIZED';
        $this->response['msg'] = 'No session found.';
        $this->response_code = 401;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}

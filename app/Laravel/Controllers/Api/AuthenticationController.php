<?php

namespace App\Laravel\Controllers\Api;

use App\Laravel\Requests\Api\ApiAuthRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\TransformerManager;
use App\Laravel\Transformers\UserTransformer;
use Illuminate\Support\Facades\Log;

class AuthenticationController extends Controller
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
        $this->guard = 'api';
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

            return response()->json($this->api_response($this->response), $this->response_code);
        }

        $user = auth($this->guard)->user();

        $this->response['status'] = true;
        $this->response['status_code'] = 'LOGIN_SUCCESS';
        $this->response['msg'] = "Hi {$user->name}!";
        $this->response['token'] = $token;
        $this->response['token_type'] = 'Bearer';
        $this->response['data'] = $this->transformer->transform($user, new UserTransformer, 'item');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function check_login()
    {
        $user = auth($this->guard)->user();

        if (! $user) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'UNAUTHORIZED';
            $this->response['msg'] = 'Invalid/Expired token. Do refresh token.';
            $this->response_code = 401;
        } else {
            $this->response['status'] = true;
            $this->response['status_code'] = 'LOGIN_SUCCESS';
            $this->response['msg'] = "Welcome {$user->name}!";
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer, 'item');
            $this->response_code = 200;
        }

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function refresh_token()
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
            Log::warning('API token refresh failed: '.$e->getMessage());

            $this->response['status'] = false;
            $this->response['status_code'] = 'TOKEN_REFRESH_FAILED';
            $this->response['msg'] = 'Unable to refresh token. Please login again.';
            $this->response_code = 401;
        }

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function logout()
    {
        $user = auth($this->guard)->user();

        if ($user) {
            auth($this->guard)->logout(true);

            $this->response['status'] = true;
            $this->response['status_code'] = 'LOGOUT_SUCCESS';
            $this->response['msg'] = 'Session closed.';
            $this->response_code = 200;
        } else {
            $this->response['status'] = false;
            $this->response['status_code'] = 'UNAUTHORIZED';
            $this->response['msg'] = 'No session found.';
            $this->response_code = 401;
        }

        return response()->json($this->api_response($this->response), $this->response_code);
    }
}

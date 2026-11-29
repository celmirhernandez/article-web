<?php

namespace App\Exceptions;

use App\Laravel\Traits\ResponseGenerator;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    use ResponseGenerator;

    public static function registerInExceptions(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (Throwable $exception, $request) {
            if ($exception instanceof ValidationException) {
                return null;
            }

            $api_response = false;
            if (in_array(strtolower($request->segment(1)), ['api', 'wh']) == 'api' or $request->header('host') == env('API_URL', '')) {
                $api_response = true;
            }

            dd($exception);
            switch (get_class($exception)) {
                case "libphonenumber\NumberParseException":
                    $response = [
                        'msg' => 'Invalid Phone number format.',
                        'status' => false,
                        'status_code' => 'INVALID_FORMAT',
                    ];
                    $status_code = 419;

                    break;
                case "Illuminate\Session\TokenMismatchException":

                    $response = [
                        'msg' => 'Token expired. Please try again',
                        'status' => false,
                        'status_code' => 'INVALID_TOKEN',
                    ];
                    $status_code = 401;

                    break;
                case 'ParseError':
                case 'Error':
                case 'UnexpectedValueException':
                case 'BadMethodCallException':
                case 'ErrorException':
                case 'ReflectionException':
                case "Symfony\Component\Debug\Exception\FatalErrorException":
                case "Symfony\Component\Debug\Exception\FatalThrowableError":
                case 'InvalidArgumentException':
                case "GuzzleHttp\Exception\ClientException":
                case "Illuminate\Contracts\Container\BindingResolutionException":
                case 'Exception':
                case 'TypeError':
                case "Facade\Ignition\Exceptions\ViewException":
                case "Symfony\Component\ErrorHandler\Error\FatalError":
                case "Symfony\Component\Routing\Exception\RouteNotFoundException":
                case "PHPOpenSourceSaver\JWTAuth\Exceptions\SecretMissingException":
                    $response = [
                        'msg' => "Server error. Code : #{$exception->getLine()}",
                        'status' => false,
                        'status_code' => 'APP_ERROR',
                    ];
                    $status_code = 500;
                    break;
                case "PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException":
                    $response = [
                        'msg' => 'Invalid Token. Unable to proceed request.',
                        'status' => false,
                        'status_code' => 'UNAUTHORIZED',
                    ];
                    $status_code = 401;

                    break;
                case "Propaganistas\LaravelPhone\Exceptions\NumberParseException":
                    $response = [
                        'msg' => 'Invalid Phone number.',
                        'status' => false,
                        'status_code' => 'APP_ERROR',
                    ];
                    $status_code = 400;
                    break;
                case "Illuminate\Database\QueryException":
                    $response = [
                        'msg' => "Database error. Code : #{$exception->getLine()}",
                        'status' => false,
                        'status_code' => 'DB_ERROR',
                    ];
                    $status_code = 500;
                    break;
                case "Symfony\Component\HttpKernel\Exception\NotFoundHttpException":
                    $status_code = $exception->getStatusCode();
                    $response = [
                        'msg' => "METHOD : {$request->server()['REQUEST_METHOD']},API : {$request->getRequestUri()} not found.",
                        'status' => false,
                        'status_code' => 'NOT_FOUND',
                    ];

                    break;
                case "Tymon\JWTAuth\Exceptions\TokenBlacklistedException":
                    $response = [
                        'msg' => 'Invalid/Expired token.',
                        'status' => false,
                        'status_code' => 'INVALID_TOKEN',
                    ];
                    $status_code = 401;
                    break;
                case "Illuminate\Auth\AuthenticationException":
                    $response = [
                        'msg' => 'Session expired.',
                        'status' => false,
                        'status_code' => 'ACCOUNT_LOGOUT',
                    ];
                    $status_code = 401;
                    break;
                case "Tymon\JWTAuth\Exceptions\TokenExpiredException":
                    $response = [
                        'msg' => 'Expired token.',
                        'status' => false,
                        'status_code' => 'EXPIRED_TOKEN',
                    ];
                    $status_code = 401;
                    break;
                case "Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException":
                    $status_code = $exception->getStatusCode();

                    $response = [
                        'msg' => "{$request->server()['REQUEST_METHOD']} METHOD API : {$request->getRequestUri()} not allowed.",
                        'status' => false,
                        'status_code' => 'METHOD_NOT_ALLOWED',
                    ];
                    break;

                case "Illuminate\Http\Exceptions\PostTooLargeException":
                    $response = [
                        'msg' => 'Unable to process attachment. File too large.',
                        'status' => false,
                        'status_code' => 'UPLOAD_SIZE_LIMIT_REACHED',
                    ];
                    $status_code = 406;
                    break;
                case "Illuminate\Foundation\Http\Exceptions\MaintenanceModeException":
                    $response = [
                        'msg' => 'Platform currently under maintenance.',
                        'status' => false,
                        'status_code' => 'MAINTENANCE_MODE',
                    ];
                    $status_code = 503;
                    break;
                default:
                    if (get_class($exception) == "Symfony\Component\HttpKernel\Exception\HttpException") {

                        if ($api_response) {
                            $response = [
                                'msg' => 'Platform currently under maintenance.',
                                'status' => false,
                                'status_code' => 'MAINTENANCE_MODE',
                            ];

                            if ($request->input('hint')) {
                                $response['hint'] = $exception->getMessage();
                            }

                            return response()->json(self::api_response($response), 503);
                        }

                        return response()->view('custom::errors.503', [], 503);
                    } else {
                        dd($exception);
                    }

            }

            callback:
            if ($api_response) {
                $response['code'] = '#'.$exception->getLine();

                if ($request->input('hint')) {
                    $response['hint'] = $exception->getMessage();
                }

                return response()->json(self::api_response($response), $status_code);
            }

            session()->flash('notification-status', 'warning');
            session()->flash('notification-msg', $response['msg']);
            if (! in_array($status_code, ['404', '500'])) {
                return redirect()->back();
            }

            $status = $status_code;

            if (view()->exists("custom::errors.$status")) {
                return response()->view("custom::errors.$status", [], $status);
            }
            // Optional generic error view fallback
            if (view()->exists('custom::errors.error')) {
                return response()->view('custom::errors.error', [], $status);
            }

        });

        // Add all other renderable/reportable logic from your old Handler render method here
        // For fallback or default, you can catch Throwable
    }
}

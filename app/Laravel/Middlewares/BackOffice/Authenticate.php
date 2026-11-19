<?php

namespace App\Laravel\Middlewares\BackOffice;

use Closure;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;

class Authenticate
{
    /**
     * The Guard implementation.
     *
     * @var Guard
     */
    protected $auth;

    /**
     * Create a new filter instance.
     *
     * @return void
     */
    public function __construct(Guard $auth)
    {
        $this->auth = $auth;
    }

    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if (! auth('admin')->check()) {
            session()->flash('notification-status', 'warning');
            session()->flash('notification-msg', 'Unauthorized access. Please login first.');

            return redirect()->route('backoffice.auth.login');
        }

        return $next($request);
    }
}

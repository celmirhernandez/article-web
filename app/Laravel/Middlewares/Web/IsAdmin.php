<?php

namespace App\Laravel\Middlewares\Web;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user('web')?->isAdmin()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => false,
                'status_code' => 'FORBIDDEN',
                'msg' => 'Administrator access is required.',
            ], 403);
        }

        session()->flash('notification-status', 'danger');
        session()->flash('notification-msg', 'Administrator access is required.');

        return redirect()->route('portal.index');
    }
}

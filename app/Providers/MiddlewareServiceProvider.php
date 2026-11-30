<?php

namespace App\Providers;

use App\Laravel\Middlewares\Api\Authenticate;
use App\Laravel\Middlewares\Api\ExistRecord;
use App\Laravel\Middlewares\Web\IsAdmin;
use App\Laravel\Middlewares\Web\RedirectIfAuthenticated;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\ServiceProvider;

class MiddlewareServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $router = $this->app['router'];
        $router->aliasMiddleware('api.auth', Authenticate::class);
        $router->aliasMiddleware('api.exist', ExistRecord::class);

        $router->aliasMiddleware('web.auth', \App\Laravel\Middlewares\Web\Authenticate::class);
        $router->aliasMiddleware('web.admin', IsAdmin::class);
        $router->aliasMiddleware('web.guest', RedirectIfAuthenticated::class);
        $router->aliasMiddleware('throttle', ThrottleRequests::class);
    }
}

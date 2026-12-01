<?php

namespace App\Providers;

use App\Laravel\Middlewares\Api\Authenticate;
use App\Laravel\Middlewares\Api\ExistRecord;
use App\Laravel\Middlewares\Backoffice\Authenticate as BackofficeAuthenticate;
use App\Laravel\Middlewares\Backoffice\RedirectIfAuthenticated as BackofficeRedirectIfAuthenticated;
use App\Laravel\Middlewares\Portal\Authenticate as PortalAuthenticate;
use App\Laravel\Middlewares\Portal\RedirectIfAuthenticated as PortalRedirectIfAuthenticated;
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

        $router->aliasMiddleware('backoffice.auth', BackofficeAuthenticate::class);
        $router->aliasMiddleware('backoffice.guest', BackofficeRedirectIfAuthenticated::class);

        $router->aliasMiddleware('portal.auth', PortalAuthenticate::class);
        $router->aliasMiddleware('portal.guest', PortalRedirectIfAuthenticated::class);

        $router->aliasMiddleware('web.auth', \App\Laravel\Middlewares\Web\Authenticate::class);
        $router->aliasMiddleware('web.guest', \App\Laravel\Middlewares\Web\RedirectIfAuthenticated::class);
        $router->aliasMiddleware('throttle', ThrottleRequests::class);
    }
}

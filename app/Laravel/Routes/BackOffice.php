<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\BackOffice";

Route::group(['as' => 'backoffce.',
    'namespace' => $namespace,
    'prefix' => 'admin',
    'middleware' => ['web'],
], function () {
    include_once app_path('Laravel\Routes\Portal\Auth.php');

    Route::group([
        'middleware' => ['portal.auth'],
    ], function () {
        Route::get('/', ['as' => 'dashboard', 'uses' => 'MainController@index']);
        Route::post('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);

        include_once app_path('Laravel\Routes\Portal\AccountManagement.php');
    });
});

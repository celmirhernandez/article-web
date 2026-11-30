<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Portal";

Route::group(['as' => 'portal.',
    'namespace' => $namespace,
    'prefix' => 'user',
    'middleware' => ['web'],
], function () {
    require app_path('Laravel\Routes\Portal\Auth.php');

    Route::group(['middleware' => ['web.auth']], function () {
        Route::get('/', ['as' => 'index', 'uses' => 'MainController@index']);

        require app_path('Laravel\Routes\Portal\Profile.php');
    });

    Route::group(['middleware' => ['web.auth', 'web.admin']], function () {
        require app_path('Laravel\Routes\Portal\Users.php');
    });
});

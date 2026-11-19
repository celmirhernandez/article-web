<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\BackOffice";

Route::group(['as' => 'backoffice.',
    'namespace' => $namespace,
    'prefix' => 'admin',
], function () {

    Route::group([
        'middleware' => ['backoffice.guest'],
    ], function () {
        include_once app_path('Laravel\Routes\BackOffice\Auth.php');
    });

    Route::group([
        'middleware' => ['backoffice.auth'],
    ], function () {
        Route::get('/', ['as' => 'index', 'uses' => 'MainController@index']);
    });
});

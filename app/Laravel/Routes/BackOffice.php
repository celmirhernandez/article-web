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
        require app_path('Laravel\Routes\BackOffice\Auth.php');
    });

    Route::group([
        'middleware' => ['backoffice.auth'],
    ], function () {
        Route::get('/', ['as' => 'index', 'uses' => 'MainController@index']);
        Route::get('profile', ['as' => 'profile', 'uses' => 'MainController@profile']);
        Route::post('profile', ['as' => 'profile.update', 'uses' => 'MainController@updateProfile']);
        Route::post('logout', ['as' => 'logout', 'uses' => 'AdminAuthController@logout']);
        require app_path('Laravel\Routes\BackOffice\Admins.php');
        require app_path('Laravel\Routes\BackOffice\Users.php');
    });
});

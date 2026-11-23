<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Portal";

Route::group(['as' => 'portal.',
    'namespace' => $namespace,
    'prefix' => 'user',
], function () {

    Route::group([
        'middleware' => ['portal.guest'],
    ], function () {
        require app_path('Laravel\Routes\Portal\Auth.php');
    });

    Route::group([
        'middleware' => ['portal.auth'],
    ], function () {
        Route::get('/', ['as' => 'home', 'uses' => 'MainController@index']);
        Route::post('logout', ['as' => 'logout', 'uses' => 'PortalAuthController@logout']);

        Route::get('profile', ['as' => 'profile', 'uses' => 'MainController@profile']);
        Route::post('profile', ['as' => 'profile.update', 'uses' => 'MainController@updateProfile']);
        require app_path('Laravel\Routes\Portal\CMS.php');

    });
});
<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Api";

Route::group([
    'namespace' => $namespace,
    'middleware' => ['api'],
], function () {
    Route::get('/', ['uses' => 'SettingController@health']);
    require app_path('Laravel\Routes\Api\ContactMessages.php');
    Route::group(['middleware' => ['throttle:5,3']], function () {
        require app_path('Laravel\Routes\Api\User\Auth.php');
        require app_path('Laravel\Routes\Api\Admin\Auth.php');
    });

    Route::group(['middleware' => ['api.auth:api']], function () {
        require app_path('Laravel\Routes\Api\User\Profile.php');
        require app_path('Laravel\Routes\Api\User\Articles.php');
    });

    Route::group(['prefix' => 'admin', 'middleware' => ['api.auth:admin_api']], function () {
        require app_path('Laravel\Routes\Api\Admin\Admins.php');
        require app_path('Laravel\Routes\Api\Admin\Users.php');
        require app_path('Laravel\Routes\Api\Admin\Articles.php');
        require app_path('Laravel\Routes\Api\Admin\ContactMessages.php');
    });
});

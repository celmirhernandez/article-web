<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Api";

Route::group(['as' => 'api.',
    'namespace' => $namespace,
    'middleware' => ['api'],
], function () {
    Route::get('/', ['as' => 'health', 'uses' => 'SettingController@health']);
    require app_path('Laravel\Routes\Api\ContactMessages.php');
    Route::group(['middleware' => ['throttle:5,3']], function () {
        require app_path('Laravel\Routes\Api\User\Auth.php');
        require app_path('Laravel\Routes\Api\Admin\Auth.php');
    });

    Route::group(['middleware' => ['api.auth:api,user']], function () {
        require app_path('Laravel\Routes\Api\User\Profile.php');
        require app_path('Laravel\Routes\Api\User\Articles.php');
    });

    Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['api.auth:admin_api,admin']], function () {
        require app_path('Laravel\Routes\Api\Admin\Admins.php');
        require app_path('Laravel\Routes\Api\Admin\Users.php');
        require app_path('Laravel\Routes\Api\Admin\Articles.php');
        require app_path('Laravel\Routes\Api\Admin\ContactMessages.php');
    });
});

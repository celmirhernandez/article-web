<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/auth'], function () {
    Route::post('login', ['uses' => 'Admin\AuthenticationController@login']);
    Route::post('logout', ['uses' => 'Admin\AuthenticationController@logout'])
        ->middleware(['api.auth:admin_api,admin']);
    Route::post('refresh-token', ['uses' => 'Admin\AuthenticationController@refresh_token'])
        ->middleware(['api.auth:admin_api,admin,true']);
    Route::post('check-login', ['uses' => 'Admin\AuthenticationController@check_login'])
        ->middleware(['api.auth:admin_api,admin']);
});

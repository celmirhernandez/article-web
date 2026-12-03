<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth'], function () {
    Route::post('login', ['uses' => 'User\AuthenticationController@login']);
    Route::post('logout', ['uses' => 'User\AuthenticationController@logout'])
        ->middleware(['api.auth:api,user']);
    Route::post('refresh-token', ['uses' => 'User\AuthenticationController@refresh_token'])
        ->middleware(['api.auth:api,user,true']);
    Route::post('check-login', ['uses' => 'User\AuthenticationController@check_login'])
        ->middleware(['api.auth:api,user']);
});

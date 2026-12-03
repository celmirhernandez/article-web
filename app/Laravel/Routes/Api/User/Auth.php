<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth', 'as' => 'auth.'], function () {
    Route::post('login', ['as' => 'login', 'uses' => 'User\AuthenticationController@login']);
    Route::post('logout', ['as' => 'logout', 'uses' => 'User\AuthenticationController@logout'])
        ->middleware(['api.auth:api,user']);
    Route::post('refresh-token', ['as' => 'refresh_token', 'uses' => 'User\AuthenticationController@refresh_token'])
        ->middleware(['api.auth:api,user,true']);
    Route::post('check-login', ['as' => 'check_login', 'uses' => 'User\AuthenticationController@check_login'])
        ->middleware(['api.auth:api,user']);
});

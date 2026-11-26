<?php

Route::group(['prefix' => 'auth', 'as' => 'auth.'], function () {
    Route::post('register', ['uses' => 'AuthenticationController@register']);
    Route::post('login', ['uses' => 'AuthenticationController@login']);
    Route::post('logout', ['uses' => 'AuthenticationController@logout']);
    Route::post('refresh-token', ['uses' => 'AuthenticationController@refresh_token']);
    Route::post('check-login', ['uses' => 'AuthenticationController@check_login']);
});

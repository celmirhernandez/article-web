<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'auth.', 'middleware' => ['portal.guest', 'throttle:5,3']], function () {
    Route::get('login', ['as' => 'login', 'uses' => 'AuthenticationController@login']);
    Route::post('login', ['as' => 'authenticate', 'uses' => 'AuthenticationController@authenticate']);
});

Route::group(['middleware' => ['portal.auth']], function () {
    Route::post('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);
});

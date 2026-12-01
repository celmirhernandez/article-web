<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'auth.', 'middleware' => ['portal.guest']], function () {
    Route::get('login', ['as' => 'login', 'uses' => 'AuthController@login']);
    Route::post('login', ['as' => 'authenticate', 'uses' => 'AuthController@authenticate']);
});

Route::group(['middleware' => ['portal.auth']], function () {
    Route::post('logout', ['as' => 'logout', 'uses' => 'AuthController@logout']);
});

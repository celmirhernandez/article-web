<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'auth.', 'middleware' => ['web.guest']], function () {
    Route::get('login', ['as' => 'login', 'uses' => 'AuthController@login']);
    Route::post('login', ['as' => 'authenticate', 'uses' => 'AuthController@authenticate']);
});

Route::group(['middleware' => ['web.auth']], function () {
    Route::get('/', ['as' => 'home', 'uses' => 'MainController@index']);
    Route::post('logout', ['as' => 'logout', 'uses' => 'AuthController@logout']);
});

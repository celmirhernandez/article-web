<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'auth.'], function () {
    Route::get('login', ['as' => 'login', 'uses' => 'AdminAuthController@login']);
    Route::post('login', ['as' => 'authenticate', 'uses' => 'AdminAuthController@authenticate']);

    Route::get('register', ['as' => 'register', 'uses' => 'AdminAuthController@register']);
    Route::post('register', ['as' => 'store', 'uses' => 'AdminAuthController@store']);
});

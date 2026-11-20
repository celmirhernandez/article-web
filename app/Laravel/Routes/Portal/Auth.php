<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'auth.'], function () {
    Route::get('login', ['as' => 'login', 'uses' => 'PortalAuthController@login']);
    Route::post('login', ['as' => 'authenticate', 'uses' => 'PortalAuthController@authenticate']);

    Route::get('register', ['as' => 'register', 'uses' => 'PortalAuthController@register']);
    Route::post('register', ['as' => 'store', 'uses' => 'PortalAuthController@store']);
});

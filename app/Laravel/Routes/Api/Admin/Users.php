<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'users.', 'prefix' => 'users'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'Admin\UserController@index']);
    Route::post('/', ['as' => 'store', 'uses' => 'Admin\UserController@store']);

    Route::get('{user}', ['as' => 'show', 'uses' => 'Admin\UserController@show'])->whereNumber('user')->withTrashed();
    Route::match(['put', 'patch'], '{user}', ['as' => 'update', 'uses' => 'Admin\UserController@update'])->whereNumber('user');
    Route::delete('{user}', ['as' => 'destroy', 'uses' => 'Admin\UserController@destroy'])->whereNumber('user');
    Route::patch('{user}/restore', ['as' => 'restore', 'uses' => 'Admin\UserController@restore'])->whereNumber('user')->withTrashed();
});

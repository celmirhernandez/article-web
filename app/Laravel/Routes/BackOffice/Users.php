<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'users.', 'prefix' => 'users'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'UserController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'UserController@create']);
    Route::post('/', ['as' => 'store', 'uses' => 'UserController@store']);

    Route::get('info/{id}', ['as' => 'show', 'uses' => 'UserController@show'])->whereNumber('id');
    Route::patch('info/{id}', ['as' => 'update', 'uses' => 'UserController@update'])->whereNumber('id');
    Route::delete('{id}', ['as' => 'destroy', 'uses' => 'UserController@destroy'])->whereNumber('id');
    Route::patch('{id}/restore', ['as' => 'restore', 'uses' => 'UserController@restore'])->whereNumber('id');
});

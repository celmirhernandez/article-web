<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'users'], function () {
    Route::get('/', ['uses' => 'Admin\UserController@index']);
    Route::post('/', ['uses' => 'Admin\UserController@store']);

    Route::get('{id}', ['uses' => 'Admin\UserController@show'])->whereNumber('id');
    Route::put('{id}', ['uses' => 'Admin\UserController@update'])->whereNumber('id');
    Route::delete('{id}', ['uses' => 'Admin\UserController@destroy'])->whereNumber('id');
    Route::patch('restore/{id}', ['uses' => 'Admin\UserController@restore'])->whereNumber('id');
});

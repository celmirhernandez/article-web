<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'admins.', 'prefix' => 'admins'], function () {
    Route::get('/', ['uses' => 'Admin\AdminController@index']);
    Route::post('/', ['uses' => 'Admin\AdminController@store']);

    Route::get('{id}', ['uses' => 'Admin\AdminController@show'])->whereNumber('id');
    Route::put('{id}', ['uses' => 'Admin\AdminController@update'])->whereNumber('id');
    Route::delete('{id}', ['uses' => 'Admin\AdminController@destroy'])->whereNumber('id');
    Route::patch('restore/{id}', ['uses' => 'Admin\AdminController@restore'])->whereNumber('id');
});

<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'admins.', 'prefix' => 'admins'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'Admin\AdminController@index']);
    Route::post('/', ['as' => 'store', 'uses' => 'Admin\AdminController@store']);

    Route::get('{admin}', ['as' => 'show', 'uses' => 'Admin\AdminController@show'])->whereNumber('admin')/* ->withTrashed() */;
    Route::match(['put', 'patch'], '{admin}', ['as' => 'update', 'uses' => 'Admin\AdminController@update'])->whereNumber('admin');
    Route::delete('{admin}', ['as' => 'destroy', 'uses' => 'Admin\AdminController@destroy'])->whereNumber('admin');
    Route::patch('{admin}/restore', ['as' => 'restore', 'uses' => 'Admin\AdminController@restore'])->whereNumber('admin')->withTrashed();
});

<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'admins.', 'prefix' => 'admins'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'AdminController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'AdminController@create']);
    Route::post('/', ['as' => 'store', 'uses' => 'AdminController@store']);

    Route::get('info/{id}', ['as' => 'show', 'uses' => 'AdminController@show'])->whereNumber('id');
    Route::patch('info/{id}', ['as' => 'update', 'uses' => 'AdminController@update'])->whereNumber('id');
    Route::delete('{id}', ['as' => 'destroy', 'uses' => 'AdminController@destroy'])->whereNumber('id');
    Route::patch('{id}/restore', ['as' => 'restore', 'uses' => 'AdminController@restore'])->whereNumber('id');
});

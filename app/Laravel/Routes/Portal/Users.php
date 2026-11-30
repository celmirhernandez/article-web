<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'users.', 'prefix' => 'manage'], function () {
    Route::get('/', ['as' => 'list', 'uses' => 'UserManagementController@list']);
    Route::get('create', ['as' => 'create', 'uses' => 'UserManagementController@create']);
    Route::post('/', ['as' => 'store', 'uses' => 'UserManagementController@store']);

    Route::get('info/{id}', ['as' => 'show', 'uses' => 'UserManagementController@show'])->whereNumber('id');
    Route::match(['put', 'patch'], 'info/{id}', ['as' => 'update', 'uses' => 'UserManagementController@update'])->whereNumber('id');
    Route::delete('{id}', ['as' => 'destroy', 'uses' => 'UserManagementController@destroy'])->whereNumber('id');
    Route::patch('{id}/restore', ['as' => 'restore', 'uses' => 'UserManagementController@restore'])->whereNumber('id');
});

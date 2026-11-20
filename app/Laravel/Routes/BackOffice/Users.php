<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'users.', 'prefix' => 'users'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'UserManagementController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'UserManagementController@create']);
    Route::get('show/{id}', ['as' => 'show', 'uses' => 'UserManagementController@show']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'UserManagementController@edit']);

    Route::post('create', ['as' => 'store', 'uses' => 'UserManagementController@store']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'UserManagementController@update']);
});

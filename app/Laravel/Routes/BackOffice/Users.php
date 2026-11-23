<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'users.', 'prefix' => 'users'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'UserManagementController@index']);
    Route::get('show/{id}', ['as' => 'show', 'uses' => 'UserManagementController@show']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'UserManagementController@edit']);

    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'UserManagementController@update']);
    Route::post('delete/{id}', ['as' => 'delete', 'uses' => 'UserManagementController@destroy']);
});

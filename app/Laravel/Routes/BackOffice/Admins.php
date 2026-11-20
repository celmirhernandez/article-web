<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'admins.', 'prefix' => 'manage'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'AdminManagementController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'AdminManagementController@create']);
    Route::get('show/{id}', ['as' => 'show', 'uses' => 'AdminManagementController@show']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'AdminManagementController@edit']);

    Route::post('create', ['as' => 'store', 'uses' => 'AdminManagementController@store']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'AdminManagementController@update']);
});

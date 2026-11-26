<?php

Route::group(['as' => 'admins.', 'prefix' => 'manage'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'AdminManagementController@index']);
    Route::get('show/{id}', ['as' => 'show', 'uses' => 'AdminManagementController@show']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'AdminManagementController@edit']);

    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'AdminManagementController@update']);
    Route::patch('password/{id}', ['as' => 'password', 'uses' => 'AdminManagementController@update_password']);
    Route::patch('restore/{id}', ['as' => 'restore', 'uses' => 'AdminManagementController@restore']);
    Route::post('delete/{id}', ['as' => 'delete', 'uses' => 'AdminManagementController@destroy']);
});

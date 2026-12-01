<?php

Route::group(['as' => 'profile.', 'prefix' => 'profile'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ProfileController@index']);
    Route::patch('/', ['uses' => 'ProfileController@update']);
    Route::patch('password', ['as' => 'password.update', 'uses' => 'ProfileController@update_password']);
});

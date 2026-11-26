<?php

Route::group(['as' => 'profile.', 'prefix' => 'profile'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ProfileController@profile']);
    Route::post('/', ['uses' => 'ProfileController@update_profile']);
    Route::patch('password', ['as' => 'password', 'uses' => 'ProfileController@update_password']);
});

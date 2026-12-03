<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
    Route::post('info', ['as' => 'info', 'uses' => 'User\ProfileController@show']);
    Route::post('update', ['as' => 'update', 'uses' => 'User\ProfileController@update']);
    Route::post('password', ['as' => 'password', 'uses' => 'User\ProfileController@update_password']);
});

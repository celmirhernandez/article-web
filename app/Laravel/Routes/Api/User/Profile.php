<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'profile'], function () {
    Route::post('info', ['uses' => 'User\ProfileController@show']);
    Route::post('update', ['uses' => 'User\ProfileController@update']);
    Route::post('password', ['uses' => 'User\ProfileController@update_password']);
});

<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
    Route::post('info', ['as' => 'info', 'uses' => 'User\ProfileController@show']);
});

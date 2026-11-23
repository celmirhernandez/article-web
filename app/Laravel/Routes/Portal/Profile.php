<?php

Route::group(['as' => 'profile.'], function () {
    Route::get('profile', ['as' => 'profile', 'uses' => 'MainController@profile']);
    Route::post('profile', ['uses' => 'MainController@updateProfile']);
});

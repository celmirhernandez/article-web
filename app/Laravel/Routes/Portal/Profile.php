<?php

Route::group(['as' => 'profile', 'prefix' => 'profile'], function () {
    Route::get('/', ['as' => 'profile', 'uses' => 'MainController@profile']);
    Route::post('/', ['uses' => 'MainController@updateProfile']);
});

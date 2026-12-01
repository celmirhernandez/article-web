<?php

Route::group(['as' => 'settings.', 'prefix' => 'settings'], function () {
    Route::get('/', ['as' => 'edit', 'uses' => 'SettingController@edit']);
    Route::patch('/', ['as' => 'update', 'uses' => 'SettingController@update']);
});

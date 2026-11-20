<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'cms.', 'prefix' => 'cms'], function () {
    Route::get('home', ['as' => 'home', 'uses' => 'PortalCMSController@home']);
    Route::get('about', ['as' => 'about', 'uses' => 'PortalCMSController@about']);
    Route::get('contact', ['as' => 'contact', 'uses' => 'PortalCMSController@contact']);
    Route::get('articles', ['as' => 'articles', 'uses' => 'PortalCMSController@articles']);
});

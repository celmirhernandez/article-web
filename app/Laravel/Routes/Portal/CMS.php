<?php

$namespace = 'CMS';

Route::group(['as' => 'cms.', 'prefix' => 'cms', 'namespace' => $namespace], function () {
    Route::get('home', ['as' => 'home', 'uses' => 'HomeController@index']);
    Route::get('articles', ['as' => 'articles', 'uses' => 'ArticlesController@index']);
    Route::get('about', ['as' => 'about', 'uses' => 'AboutController@index']);
    Route::get('contact', ['as' => 'contact', 'uses' => 'ContactController@index']);

    Route::post('about', ['uses' => 'AboutController@store']);
});

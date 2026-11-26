<?php

Route::group(['as' => 'articles.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticlesController@index']);
    Route::get('info/{id?}', ['as' => 'info', 'uses' => 'ArticlesController@show']);
    Route::post('create', ['as' => 'create', 'uses' => 'ArticlesController@create']);
    Route::put('edit/{id?}', ['uses' => 'ArticlesController@update']);
    Route::delete('delete/{id?}', ['uses' => 'ArticlesController@destroy']);
});

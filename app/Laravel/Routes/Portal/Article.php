<?php

Route::group(['as' => 'articles.', 'prefix' => 'articles'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticlesController@index']);
    Route::get('info/{id?}', ['as' => 'info', 'uses' => 'ArticlesController@show']);
    Route::get('create', ['as' => 'create', 'uses' => 'ArticlesController@create']);
    Route::post('create', ['as' => 'store', 'uses' => 'ArticlesController@store']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'ArticlesController@edit']);
    Route::put('edit/{id?}', ['as' => 'update', 'uses' => 'ArticlesController@update']);
    Route::patch('restore/{id}', ['as' => 'restore', 'uses' => 'ArticlesController@restore']);
    Route::delete('delete/{id}', ['as' => 'delete', 'uses' => 'ArticlesController@destroy']);
});

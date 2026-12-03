<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'articles.', 'prefix' => 'articles'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticleController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'ArticleController@create']);
    Route::post('/', ['as' => 'store', 'uses' => 'ArticleController@store']);

    Route::get('info/{id}', ['as' => 'show', 'uses' => 'ArticleController@show'])->whereNumber('id');
    Route::patch('info/{id}', ['as' => 'update', 'uses' => 'ArticleController@update'])->whereNumber('id');
    Route::delete('{id}', ['as' => 'destroy', 'uses' => 'ArticleController@destroy'])->whereNumber('id');
    Route::patch('{id}/restore', ['as' => 'restore', 'uses' => 'ArticleController@restore'])->whereNumber('id');
});

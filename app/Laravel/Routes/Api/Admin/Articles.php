<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'articles.', 'prefix' => 'articles'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'Admin\ArticleController@index']);
    Route::post('/', ['as' => 'store', 'uses' => 'Admin\ArticleController@store']);

    Route::get('{article}', ['as' => 'show', 'uses' => 'Admin\ArticleController@show'])->whereNumber('article')->withTrashed();
    Route::match(['put', 'patch'], '{article}', ['as' => 'update', 'uses' => 'Admin\ArticleController@update'])->whereNumber('article');
    Route::delete('{article}', ['as' => 'destroy', 'uses' => 'Admin\ArticleController@destroy'])->whereNumber('article');
    Route::patch('{article}/restore', ['as' => 'restore', 'uses' => 'Admin\ArticleController@restore'])->whereNumber('article')->withTrashed();
});

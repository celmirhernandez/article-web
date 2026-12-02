<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'articles', 'as' => 'article.'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'User\ArticleController@index']);
    Route::post('info', ['as' => 'info', 'uses' => 'User\ArticleController@show'])->middleware(['api.exist:article', 'api.exist:own_article']);
    Route::post('create', ['as' => 'create', 'uses' => 'User\ArticleController@store']);
    Route::post('edit', ['as' => 'edit', 'uses' => 'User\ArticleController@update'])->middleware(['api.exist:article', 'api.exist:own_article']);
    Route::post('delete', ['as' => 'delete', 'uses' => 'User\ArticleController@destroy'])->middleware(['api.exist:article', 'api.exist:own_article']);
});

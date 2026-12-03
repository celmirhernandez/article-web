<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'articles'], function () {
    Route::post('/', ['uses' => 'User\ArticleController@index']);
    Route::post('info', ['uses' => 'User\ArticleController@show'])->middleware(['api.exist:article', 'api.exist:own_article']);
    Route::post('create', ['uses' => 'User\ArticleController@store']);
    Route::post('edit', ['uses' => 'User\ArticleController@update'])->middleware(['api.exist:article', 'api.exist:own_article']);
    Route::post('delete', ['uses' => 'User\ArticleController@destroy'])->middleware(['api.exist:article', 'api.exist:own_article']);
});

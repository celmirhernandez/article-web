<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'articles'], function () {
    Route::get('/', ['uses' => 'Admin\ArticleController@index']);
    Route::post('/', ['uses' => 'Admin\ArticleController@store']);

    Route::get('{id}', ['uses' => 'Admin\ArticleController@show'])->whereNumber('id');
    Route::put('{id}', ['uses' => 'Admin\ArticleController@update'])->whereNumber('id');
    Route::delete('{id}', ['uses' => 'Admin\ArticleController@destroy'])->whereNumber('id');
    Route::patch('restore/{id}', ['uses' => 'Admin\ArticleController@restore'])->whereNumber('id');
});

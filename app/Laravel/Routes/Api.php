<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Api";

Route::group(['as' => 'api.',
    'namespace' => $namespace,
    'middleware' => ['api'],
], function () {
    Route::get('/', 'SettingController@health')->name('health');

    Route::group(['prefix' => 'articles', 'as' => 'article.'], function () {
        Route::post('/', ['as' => 'index', 'uses' => 'ArticleController@index']);
        Route::post('info/{id?}', ['as' => 'info', 'uses' => 'ArticleController@show']); /* ->middleware(['api.exist:article', 'api.exist:own_article']); */
        Route::post('create', ['as' => 'create', 'uses' => 'ArticleController@store']);
        Route::post('edit/{id?}', ['as' => 'edit', 'uses' => 'ArticleController@update']); /* ->middleware(['api.exist:article', 'api.exist:own_article']); */
        Route::post('delete/{id?}', ['as' => 'delete', 'uses' => 'ArticleController@destroy']); /* ->middleware(['api.exist:article', 'api.exist:own_article']); */
    });

    require app_path('Laravel\Routes\Api\Auth.php');
});

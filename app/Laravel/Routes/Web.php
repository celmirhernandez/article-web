<?php

use App\Laravel\Models\User;
use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Web";
$reservedUsernames = implode('|', array_map(fn ($username) => preg_quote($username, '/'), User::RESERVED_USERNAMES));
$usernamePattern = '(?!(?:'.$reservedUsernames.')(?:/|$))[A-Za-z0-9_-]+';

Route::group([
    'as' => 'web.',
    'namespace' => $namespace,
    'middleware' => ['web'],
], function () use ($usernamePattern) {
    Route::get('/', ['as' => 'home', 'uses' => 'MainController@index']);
    Route::get('about', ['as' => 'about', 'uses' => 'MainController@about']);
    Route::get('article', ['as' => 'article', 'uses' => 'MainController@article']);
    Route::get('articles', ['as' => 'articles', 'uses' => 'MainController@articles']);
    Route::get('contact', ['as' => 'contact', 'uses' => 'MainController@contact']);

    Route::get('{username}/about', ['as' => 'user.about', 'uses' => 'MainController@about'])
        ->where('username', $usernamePattern);
    Route::get('{username}/articles', ['as' => 'user.articles', 'uses' => 'MainController@articles'])
        ->where('username', $usernamePattern);
    Route::get('{username}/contact', ['as' => 'user.contact', 'uses' => 'MainController@contact'])
        ->where('username', $usernamePattern);
    Route::get('{username}/article/{slug}', ['as' => 'user.article', 'uses' => 'MainController@article'])
        ->where(['username' => $usernamePattern, 'slug' => '[a-z0-9-]+']);
    Route::get('{username}', ['as' => 'user.home', 'uses' => 'MainController@index'])
        ->where('username', $usernamePattern);
});

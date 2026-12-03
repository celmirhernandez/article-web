<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'contact-messages.', 'prefix' => 'contact-messages'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'Admin\ContactMessageController@index']);
    Route::get('{id}', ['as' => 'show', 'uses' => 'Admin\ContactMessageController@show'])->whereNumber('id');
    Route::patch('{id}/read', ['as' => 'read', 'uses' => 'Admin\ContactMessageController@read'])->whereNumber('id');
});

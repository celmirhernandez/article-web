<?php

use Illuminate\Support\Facades\Route;

Route::group(['as' => 'contact-messages.', 'prefix' => 'contact-messages'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ContactMessageController@index']);
    Route::patch('{id}/read', ['as' => 'read', 'uses' => 'ContactMessageController@read'])->whereNumber('id');
});

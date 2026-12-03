<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'contact-messages'], function () {
    Route::get('/', ['uses' => 'Admin\ContactMessageController@index']);
    Route::get('{id}', ['uses' => 'Admin\ContactMessageController@show'])->whereNumber('id');
    Route::patch('{id}/read', ['uses' => 'Admin\ContactMessageController@read'])->whereNumber('id');
});

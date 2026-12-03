<?php

use Illuminate\Support\Facades\Route;

Route::post('contact-messages', ['as' => 'contact-messages.store', 'uses' => 'ContactMessageController@store']);

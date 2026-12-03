<?php

use Illuminate\Support\Facades\Route;

Route::post('contact-messages', ['uses' => 'ContactMessageController@store']);

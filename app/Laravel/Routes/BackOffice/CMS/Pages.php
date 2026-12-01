<?php

Route::group(['as' => 'pages.', 'prefix' => 'pages', 'where' => ['page' => 'home|articles|contact|about']], function () {
    Route::get('{page}', ['as' => 'edit', 'uses' => 'PageController@edit']);
    Route::patch('{page}', ['as' => 'update', 'uses' => 'PageController@update']);
});

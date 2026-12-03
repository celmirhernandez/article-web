<?php

Route::group(['as' => 'sections.', 'prefix' => 'sections'], function () {
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'SectionController@edit'])->whereNumber('id');
    Route::patch('{id}', ['as' => 'update', 'uses' => 'SectionController@update'])->whereNumber('id');
    Route::delete('{id}', ['as' => 'destroy', 'uses' => 'SectionController@destroy'])->whereNumber('id');
});

Route::group(['as' => 'sections.', 'prefix' => 'pages/{page}/sections', 'where' => ['page' => 'home|articles|contact|about']], function () {
    Route::post('/', ['as' => 'store', 'uses' => 'SectionController@store']);
    Route::post('reorder', ['as' => 'reorder', 'uses' => 'SectionController@reorder']);
});

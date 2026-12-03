<?php

Route::group(['as' => 'sections.', 'prefix' => 'sections'], function () {
    Route::get('{section}/edit', ['as' => 'edit', 'uses' => 'SectionController@edit'])->whereNumber('section');
    Route::patch('{section}', ['as' => 'update', 'uses' => 'SectionController@update'])->whereNumber('section');
    Route::delete('{section}', ['as' => 'destroy', 'uses' => 'SectionController@destroy'])->whereNumber('section');
});

Route::group(['as' => 'sections.', 'prefix' => 'pages/{page}/sections', 'where' => ['page' => 'home|articles|contact|about']], function () {
    Route::post('/', ['as' => 'store', 'uses' => 'SectionController@store']);
    Route::post('reorder', ['as' => 'reorder', 'uses' => 'SectionController@reorder']);
});

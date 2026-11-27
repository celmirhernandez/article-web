<?php

$namespace = 'CMS';

Route::group(['as' => 'cms.', 'prefix' => 'cms', 'namespace' => $namespace], function () {
    Route::get('home', ['as' => 'home', 'uses' => 'HomeController@index']);
    Route::get('about', ['as' => 'about', 'uses' => 'AboutController@index']);
    Route::get('contact', ['as' => 'contact', 'uses' => 'ContactController@index']);
    Route::get('articles', ['as' => 'articles', 'uses' => 'ArticlesController@index']);

    Route::post('{page}/sections', ['as' => 'sections.store', 'uses' => 'SectionController@store'])
        ->where('page', 'home|articles|about|contact');
    Route::get('{page}/sections/{section}/edit', ['as' => 'sections.edit', 'uses' => 'SectionController@edit'])
        ->where('page', 'home|articles|about|contact');
    Route::put('{page}/sections/{section}', ['as' => 'sections.update', 'uses' => 'SectionController@update'])
        ->where('page', 'home|articles|about|contact');
    Route::delete('{page}/sections/{section}', ['as' => 'sections.destroy', 'uses' => 'SectionController@destroy'])
        ->where('page', 'home|articles|about|contact');
    Route::post('{page}/sections/{section}/duplicate', ['as' => 'sections.duplicate', 'uses' => 'SectionController@duplicate'])
        ->where('page', 'home|articles|about|contact');
    Route::post('{page}/sections/{section}/toggle', ['as' => 'sections.toggle', 'uses' => 'SectionController@toggle'])
        ->where('page', 'home|articles|about|contact');
    Route::post('{page}/sections/{section}/move', ['as' => 'sections.move', 'uses' => 'SectionController@move'])
        ->where('page', 'home|articles|about|contact');
});

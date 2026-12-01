<?php

use Illuminate\Support\Facades\Route;

$namespace = "\App\Laravel\Controllers\BackOffice\CMS";

Route::group(['as' => 'cms.',
    'namespace' => $namespace,
    'prefix' => 'cms',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'PageController@index']);

    require app_path('Laravel\Routes\BackOffice\CMS\Pages.php');
    require app_path('Laravel\Routes\BackOffice\CMS\Sections.php');
    require app_path('Laravel\Routes\BackOffice\CMS\Settings.php');
});

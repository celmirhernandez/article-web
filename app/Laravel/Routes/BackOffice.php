<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\BackOffice";

Route::group(['as' => 'backoffice.',
    'namespace' => $namespace,
    'prefix' => 'admin',
    'middleware' => ['web'],
], function () {
    require app_path('Laravel\Routes\BackOffice\Auth.php');

    Route::group(['middleware' => ['backoffice.auth']], function () {
        Route::get('/', ['as' => 'index', 'uses' => 'MainController@index']);
        require app_path('Laravel\Routes\BackOffice\Profile.php');
        require app_path('Laravel\Routes\BackOffice\Admins.php');
        require app_path('Laravel\Routes\BackOffice\Users.php');
        require app_path('Laravel\Routes\BackOffice\Articles.php');
        require app_path('Laravel\Routes\BackOffice\ContactMessages.php');
        require app_path('Laravel\Routes\BackOffice\CMS.php');
    });
});

<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Portal";

Route::group(['as' => 'portal.',
    'namespace' => $namespace,
    'prefix' => 'user',
], function () {

    Route::group([
        'middleware' => ['portal.guest'],
    ], function () {
        require app_path('Laravel\Routes\Portal\Auth.php');
    });

    Route::group([
        'middleware' => ['portal.auth'],
    ], function () {
        Route::get('/', ['as' => 'home', 'uses' => 'MainController@index']);
        Route::post('logout', ['as' => 'logout', 'uses' => 'PortalAuthController@logout']);
        require app_path('Laravel\Routes\Portal\Profile.php');
        require app_path('Laravel\Routes\Portal\Article.php');
        require app_path('Laravel\Routes\Portal\CMS.php');
    });
});

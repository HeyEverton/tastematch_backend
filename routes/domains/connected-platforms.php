<?php

use App\Domains\ConnectedPlatforms\Controllers\ConnectedPlatformController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ConnectedPlatforms Domain Routes
|--------------------------------------------------------------------------
|
| Rotas para o domínio ConnectedPlatforms
|
*/

Route::group([
    'middleware' => ['auth:api'],
    'as' => 'connected-platform'
], function () {

    // ConnectedPlatform Routes
    Route::apiResource('connected-platforns', ConnectedPlatformController::class);
    Route::post('connected-platforns/search', [ConnectedPlatformController::class, 'search']);
    
    Route::get('connected-platforns/listar/user', [ConnectedPlatformController::class, 'listarUser']);
});

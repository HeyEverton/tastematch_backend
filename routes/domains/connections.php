<?php

use App\Domains\Connections\Controllers\FriendshipController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Connections Domain Routes
|--------------------------------------------------------------------------
|
| Rotas para o domínio Connections
|
*/

Route::group([
    'middleware' => ['auth:api'],
    'as' => 'friendship'
], function () {

    // Friendship Routes
    Route::apiResource('friendships', FriendshipController::class);
    Route::post('friendships/search', [FriendshipController::class, 'search']);
    
    Route::get('friendships/listar/user', [FriendshipController::class, 'listarUser']);
    Route::get('friendships/listar/user', [FriendshipController::class, 'listarUser']);
});

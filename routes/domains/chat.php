<?php

use App\Domains\Chat\Controllers\ConversationController;
use App\Domains\Chat\Controllers\DirectMessageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Chat Domain Routes
|--------------------------------------------------------------------------
|
| Rotas para o domínio Chat
|
*/

Route::group([
    'middleware' => ['auth:api'],
    'as' => 'conversation'
], function () {

    // Conversation Routes
    Route::apiResource('conversations', ConversationController::class);
    Route::post('conversations/search', [ConversationController::class, 'search']);
    
    Route::get('conversations/listar/user', [ConversationController::class, 'listarUser']);
    Route::get('conversations/listar/user', [ConversationController::class, 'listarUser']);

    // DirectMessage Routes
    Route::apiResource('direct-messages', DirectMessageController::class);
    Route::get('direct-messages/listar/conversation', [DirectMessageController::class, 'listarConversation']);
    Route::get('direct-messages/listar/user', [DirectMessageController::class, 'listarUser']);
    });

<?php

use App\Domains\MusicDNA\Controllers\MusicalGenreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| MusicDNA Domain Routes
|--------------------------------------------------------------------------
|
| Rotas para o domínio MusicDNA
|
*/

Route::group([
    'middleware' => ['auth:api'],
    'as' => 'musical-genre'
], function () {

    // MusicalGenre Routes
    Route::apiResource('musical-genres', MusicalGenreController::class);
    Route::post('musical-genres/search', [MusicalGenreController::class, 'search']);
    
});

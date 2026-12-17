<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GameController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/round', [GameController::class, 'round']);
    Route::post('/guess', [GameController::class, 'guess']);
    Route::get('/memes', [GameController::class, 'memes']);
});

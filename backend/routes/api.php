<?php

use App\Http\Controllers\Api\V1\GameController;
use App\Http\Controllers\Api\V1\LeaderboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:60,1')->group(function (): void {
    Route::post('/games/start', [GameController::class, 'start']);
    Route::get('/games/{publicId}', [GameController::class, 'show']);
    Route::post('/games/{publicId}/answer', [GameController::class, 'answer']);
    Route::post('/games/{publicId}/finish', [GameController::class, 'finish']);

    Route::get('/leaderboard', [LeaderboardController::class, 'index']);
});

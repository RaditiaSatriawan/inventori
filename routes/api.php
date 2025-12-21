<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ItemApiController;

// LOGIN API
Route::post('/login', [AuthController::class, 'login']);

// PROTECTED API
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/items', [ItemApiController::class, 'index']);
    Route::post('/items', [ItemApiController::class, 'store']);
    Route::get('/items/{id}', [ItemApiController::class, 'show']);
    Route::delete('/items/{id}', [ItemApiController::class, 'destroy']);

    Route::post('/logout', [AuthController::class, 'logout']);
});

<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/setLogin', [AuthController::class, 'setLogin']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/setLogout', [AuthController::class, 'setLogout']);
        Route::get('/getSesion', [AuthController::class, 'getSesion']);
    });
});

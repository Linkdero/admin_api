<?php

use App\Http\Controllers\Api\Modulo\ModuloController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:admin,editor,lector'])->prefix('modulos')->group(function (): void {
    Route::get('/getModulos', [ModuloController::class, 'getModulos']);
    Route::get('/getModulo', [ModuloController::class, 'getModulo']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('modulos')->group(function (): void {
    Route::post('/setModulo', [ModuloController::class, 'setModulo']);
    Route::put('/setModulo', [ModuloController::class, 'setModulo']);
    Route::delete('/setEliminarModulo', [ModuloController::class, 'setEliminarModulo']);
});

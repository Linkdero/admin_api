<?php

use App\Http\Controllers\Api\SubModulo\SubModuloController;
use Illuminate\Support\Facades\Route;

Route::prefix('sub_modulos')->group(function (): void {
    Route::get('/getSubModulos', [SubModuloController::class, 'getSubModulos']);
    Route::get('/getSubModulo', [SubModuloController::class, 'getSubModulo']);
    Route::post('/setSubModulo', [SubModuloController::class, 'setSubModulo']);
    Route::put('/setSubModulo', [SubModuloController::class, 'setSubModulo']);
    Route::delete('/setEliminarSubModulo', [SubModuloController::class, 'setEliminarSubModulo']);
});

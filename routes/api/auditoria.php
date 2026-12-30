<?php

use App\Http\Controllers\Api\Auditoria\AuditoriaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('auditorias')->group(function (): void {
    Route::get('/getAuditorias', [AuditoriaController::class, 'getAuditorias']);
});

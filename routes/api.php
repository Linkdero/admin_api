<?php

use App\Http\Controllers\Api\Health\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health/getHealth', [HealthController::class, 'getHealth']);

require __DIR__.'/api/auth.php';
require __DIR__.'/api/auditoria.php';
require __DIR__.'/api/blog.php';
require __DIR__.'/api/modulo.php';
require __DIR__.'/api/sub_modulo.php';

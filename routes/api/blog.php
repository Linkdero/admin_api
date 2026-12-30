<?php

use App\Http\Controllers\Api\Blog\BlogProxyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:admin,editor,lector'])
    ->any('/blog/{path}', [BlogProxyController::class, 'handle'])
    ->where('path', '.*');

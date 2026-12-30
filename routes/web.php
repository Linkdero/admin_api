<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn (): array => ['name' => 'admin_api']);

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SwaggerController;
use App\Http\Middleware\SwaggerBasicAuthMiddleware;

Route::get('api/documentation', [SwaggerController::class, 'index'])
    ->middleware(SwaggerBasicAuthMiddleware::class);

Route::get('api/documentation/json', [SwaggerController::class, 'json'])
    ->middleware(SwaggerBasicAuthMiddleware::class);

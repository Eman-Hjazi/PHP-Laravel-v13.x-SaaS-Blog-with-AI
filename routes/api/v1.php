<?php

use App\Http\Controllers\Api\V1\AccessCheckTokenController;
use App\Http\Controllers\Api\V1\PostController;
use Illuminate\Support\Facades\Route;

Route::post('auth/access-tokens', [AccessCheckTokenController::class, 'store'])
    ->middleware('guest:sanctum');

Route::apiResource('posts', PostController::class)
    ->middlewareFor([
        'store',
        'update',
        'destroy'
    ], 'auth:sanctum');

Route::delete('auth/access-tokens/{id?}', [AccessCheckTokenController::class, 'destroy'])
    ->middleware('auth:sanctum');

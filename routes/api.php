<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;

Route::prefix('v1')->group (function () {

    // Rutas públicas
    Route::post('login', [AuthController::class, 'login']);
    Route::get('products/find-by-name', [ProductController::class, 'findByName']);
    Route::apiResource('products', ProductController::class);

    // Rutas protegidas (Requieren Token)
        Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::apiResource('categories', CategoryController::class);
    });

});

<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryApiController;
use App\Http\Controllers\Api\V1\ProductApiController;
use App\Http\Controllers\Api\V1\SupplierApiController;
use App\Http\Controllers\HealthCheckController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthCheckController::class)->name('api.health');

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::apiResource('products', ProductApiController::class)->only(['index', 'show']);
    Route::apiResource('categories', CategoryApiController::class)->only(['index', 'show']);
    Route::apiResource('suppliers', SupplierApiController::class)->only(['index', 'show']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::apiResource('products', ProductApiController::class)->except(['index', 'show']);
        Route::apiResource('categories', CategoryApiController::class)->except(['index', 'show']);
        Route::apiResource('suppliers', SupplierApiController::class)->except(['index', 'show']);
    });
});

<?php

use App\Http\Controllers\StockItemController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->middleware(['throttle:60,1'])
    ->group(function (): void {
        Route::apiResource('products', StockItemController::class)->only(['index', 'show']);

        Route::middleware(['warehouse.access'])->group(function (): void {
            Route::apiResource('products', StockItemController::class)->only(['store']);
        });

        Route::middleware(['auth:sanctum'])->group(function (): void {
            Route::apiResource('products', StockItemController::class)->only(['destroy']);
        });
    });

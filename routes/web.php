<?php

use App\Http\Controllers\StockItemController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/health', [StockItemController::class, 'health'])->name('health');

Route::post('/login', [WebAuthController::class, 'login'])->name('login');
Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('warehouse')->name('warehouse.')->group(function (): void {
    Route::get('/', [StockItemController::class, 'index'])->name('index');
    Route::post('/', [StockItemController::class, 'store'])
        ->middleware('warehouse.access')
        ->name('store');
    Route::get('/{product}', [StockItemController::class, 'show'])
        ->whereNumber('product')
        ->name('show');
    Route::delete('/{product}', [StockItemController::class, 'destroy'])
        ->whereNumber('product')
        ->middleware('auth')
        ->name('destroy');
});

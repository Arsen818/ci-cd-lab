<?php

use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\StockItemController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\SupplierController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/health', HealthCheckController::class)->name('health');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login']);
    Route::get('/register', [WebAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register']);
});

Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::resource('catalog', ProductController::class)->except(['index', 'show']);
    Route::resource('categories', CategoryController::class)->except(['index', 'show']);
    Route::resource('suppliers', SupplierController::class)->except(['index', 'show']);
    Route::get('/sentry-debug', [HealthCheckController::class, 'debugSentry'])->name('sentry.debug');
});

Route::resource('catalog', ProductController::class)->only(['index', 'show']);
Route::resource('categories', CategoryController::class)->only(['index', 'show']);
Route::resource('suppliers', SupplierController::class)->only(['index', 'show']);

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

<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShopSettingsController;
use App\Http\Controllers\Superadmin\SuperadminDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // POS & Inventory
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::resource('categories', CategoryController::class)->except(['create', 'show']);
    Route::resource('products', ProductController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/reports/print/{id}', [ReportController::class, 'print'])->name('reports.print');
    Route::get('/reports/{id}', [ReportController::class, 'show'])->name('reports.show');

    // Shop Settings (restricted to admin role inside controller)
    Route::get('/settings', [ShopSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [ShopSettingsController::class, 'update'])->name('settings.update');

    // Superadmin Dashboard Portal
    Route::middleware('superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard', [SuperadminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/shops', [SuperadminDashboardController::class, 'shops'])->name('shops');
        Route::delete('/shops/{id}', [SuperadminDashboardController::class, 'deleteShop'])->name('shops.destroy');
        Route::post('/shops/{id}/approve', [SuperadminDashboardController::class, 'approveShop'])->name('shops.approve');
        Route::post('/shops/{id}/reject', [SuperadminDashboardController::class, 'rejectShop'])->name('shops.reject');
        Route::get('/users', [SuperadminDashboardController::class, 'users'])->name('users');
    });
});

require __DIR__.'/auth.php';

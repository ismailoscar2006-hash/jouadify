<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FlowController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\ZoneController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('landing');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/charts', [DashboardController::class, 'charts'])->name('dashboard.charts');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    Route::get('/search', SearchController::class)->name('search');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');

    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/data', [StockController::class, 'data'])->name('stock.data');

    Route::get('/transport', [TransportController::class, 'index'])->name('transport.index');
    Route::post('/transport', [TransportController::class, 'calculate'])->name('transport.calculate');

    Route::get('/flows/export', [FlowController::class, 'export'])
        ->middleware('admin')
        ->name('flows.export');

    Route::get('/flows/{flow}/data', [FlowController::class, 'showData'])
        ->middleware('admin')
        ->name('flows.data');

    Route::resource('flows', FlowController::class);

    Route::resource('zones', ZoneController::class);

    Route::get('/activity', [ActivityLogController::class, 'index'])
        ->middleware('admin')
        ->name('activity.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

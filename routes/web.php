<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DevicesController;
use App\Http\Controllers\ReadingsController;
use App\Http\Controllers\AlertsController;

Route::redirect('/', '/login');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dispositivos', [DevicesController::class, 'index'])->name('devices');
    Route::post('/dispositivos', [DevicesController::class, 'store'])->name('devices.store');
    Route::put('/dispositivos/{device}', [DevicesController::class, 'update'])->name('devices.update');
    Route::delete('/dispositivos/{device}', [DevicesController::class, 'destroy'])->name('devices.destroy');
    Route::get('/leituras', [ReadingsController::class, 'index'])->name('readings');
    Route::get('/alertas', [AlertsController::class, 'index'])->name('alerts');
    Route::post('/alertas/resolver-todos', [AlertsController::class, 'resolveAll'])->name('alerts.resolve-all');
    Route::patch('/alertas/{alert}/status', [AlertsController::class, 'toggleStatus'])->name('alerts.toggle-status');
});

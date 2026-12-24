<?php

use App\Http\Controllers\Control\ActivityLogController;
use App\Http\Controllers\Control\DashboardController;
use App\Http\Controllers\Control\LoginHistoryController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::prefix('control')
    ->name('control.')
    ->middleware(['auth', 'verified', 'mfa.enrolled', 'role:owner|editor'])
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::middleware(['role:owner', 'can:manage-system'])->group(function () {
            Route::get('/system/activity', ActivityLogController::class)->name('system.activity');
            Route::get('/system/login-history', LoginHistoryController::class)->name('system.login-history');

            Route::get('/system/settings', function () {
                return Inertia::render('control/Placeholder', [
                    'title' => 'System settings',
                    'description' => 'Global platform settings will be added here in later phases.',
                ]);
            })->name('system.settings');
        });
    });

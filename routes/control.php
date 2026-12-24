<?php

use App\Http\Controllers\Control\ActivityLogController;
use App\Http\Controllers\Control\DashboardController;
use App\Http\Controllers\Control\LoginHistoryController;
use App\Http\Controllers\Control\MediaController;
use App\Http\Controllers\Control\ProfileController;
use App\Http\Controllers\Control\SocialLinkController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::prefix('control')
    ->name('control.')
    ->middleware(['auth', 'verified', 'mfa.enrolled', 'role:owner|editor'])
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        // Identity
        Route::get('/identity/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/identity/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/identity/social-links', [SocialLinkController::class, 'index'])->name('social-links.index');
        Route::post('/identity/social-links', [SocialLinkController::class, 'store'])->name('social-links.store');
        Route::put('/identity/social-links/{socialLink}', [SocialLinkController::class, 'update'])->name('social-links.update');
        Route::delete('/identity/social-links/{socialLink}', [SocialLinkController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('social-links.destroy');

        // Site — Media library
        Route::get('/site/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/site/media', [MediaController::class, 'store'])->name('media.store');
        Route::patch('/site/media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::get('/site/media/{media}/file', [MediaController::class, 'file'])->name('media.file');
        Route::delete('/site/media/{media}', [MediaController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('media.destroy');

        // System (owner only)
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

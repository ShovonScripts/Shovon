<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('/_styleguide', function () {
    abort_unless(app()->environment(['local', 'testing']), 404);

    return view('public.styleguide');
})->name('styleguide');

Route::middleware(['auth', 'verified', 'mfa.enrolled'])->group(function () {
    Route::get('control', function () {
        return Inertia::render('Dashboard');
    })->name('control.dashboard');

    Route::redirect('dashboard', '/control')->name('dashboard');
});

require __DIR__.'/settings.php';

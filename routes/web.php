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

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

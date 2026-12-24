<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('/_styleguide', function () {
    abort_unless(app()->environment(['local', 'testing']), 404);

    return view('public.styleguide');
})->name('styleguide');

Route::redirect('dashboard', '/control')
    ->middleware(['auth', 'verified', 'mfa.enrolled'])
    ->name('dashboard');

require __DIR__.'/control.php';
require __DIR__.'/settings.php';

<?php

use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ExperienceController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/experience', ExperienceController::class)->name('experience');

Route::get('/_styleguide', function () {
    abort_unless(app()->environment(['local', 'testing']), 404);

    return view('public.styleguide');
})->name('styleguide');

Route::redirect('dashboard', '/control')
    ->middleware(['auth', 'verified', 'mfa.enrolled'])
    ->name('dashboard');

require __DIR__.'/control.php';
require __DIR__.'/settings.php';

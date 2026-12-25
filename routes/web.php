<?php

use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\CreativeController;
use App\Http\Controllers\Public\ExperienceController;
use App\Http\Controllers\Public\ExpertiseController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\InsightsController;
use App\Http\Controllers\Public\NowController;
use App\Http\Controllers\Public\ProjectController;
use App\Http\Controllers\Public\ResumeController;
use App\Http\Controllers\Public\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/experience', ExperienceController::class)->name('experience');

Route::get('/expertise', [ExpertiseController::class, 'index'])->name('expertise.index');
Route::get('/expertise/{slug}', [ExpertiseController::class, 'show'])->name('expertise.show');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/creative', CreativeController::class)->name('creative');

Route::get('/insights', [InsightsController::class, 'index'])->name('insights.index');
Route::get('/insights/{slug}', [InsightsController::class, 'show'])->name('insights.show');

Route::get('/now', NowController::class)->name('now');

Route::get('/resume', [ResumeController::class, 'index'])->name('resume.index');
Route::get('/resume/{slug}', [ResumeController::class, 'show'])->name('resume.show');
Route::get('/resume/{slug}/download', [ResumeController::class, 'download'])->name('resume.download');

Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/_styleguide', function () {
    abort_unless(app()->environment(['local', 'testing']), 404);

    return view('public.styleguide');
})->name('styleguide');

Route::redirect('dashboard', '/control')
    ->middleware(['auth', 'verified', 'mfa.enrolled'])
    ->name('dashboard');

require __DIR__.'/control.php';
require __DIR__.'/settings.php';

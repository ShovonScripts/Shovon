<?php

use App\Models\ContactMessage;
use App\Models\LoginEvent;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Retention policies (docs/11-security-privacy.md)
Schedule::command('model:prune', ['--model' => [LoginEvent::class, ContactMessage::class]])->daily();

// Backups (docs/11-security-privacy.md): daily database, weekly full (including media), 30-day cleanup
Schedule::command('backup:clean')->dailyAt('02:30');
if (function_exists('proc_open')) {
    Schedule::command('backup:run', ['--only-db' => true])->dailyAt('03:00');
    Schedule::command('backup:run')->weeklyOn(0, '04:00');
} else {
    Schedule::command('shovon:backup-db --verify')->dailyAt('03:00');
}

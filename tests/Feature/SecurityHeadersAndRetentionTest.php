<?php

use App\Models\ContactMessage;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('sends security headers on public responses', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
        ->assertHeader('Content-Security-Policy-Report-Only');

    expect($response->headers->get('Content-Security-Policy-Report-Only'))
        ->toContain("frame-ancestors 'none'")
        ->toContain("frame-src 'self' https://www.youtube-nocookie.com https://player.vimeo.com");
});

it('sends HSTS header on HTTPS requests', function () {
    $response = $this->get('https://localhost/');

    $response->assertOk()
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
});

it('prunes spam contact messages older than 30 days while keeping genuine and recent messages', function () {
    $oldSpam = ContactMessage::query()->create([
        'name' => 'Old Spam',
        'email' => 'spam@example.test',
        'message' => 'Old spam body.',
        'status' => 'spam',
    ]);
    $oldSpam->forceFill(['created_at' => now()->subDays(31)])->saveQuietly();

    $recentSpam = ContactMessage::query()->create([
        'name' => 'Recent Spam',
        'email' => 'recent@example.test',
        'message' => 'Recent spam body.',
        'status' => 'spam',
    ]);

    $oldGenuine = ContactMessage::query()->create([
        'name' => 'Genuine Sender',
        'email' => 'genuine@example.test',
        'message' => 'Real inquiry older than 30 days.',
        'status' => 'read',
    ]);
    $oldGenuine->forceFill(['created_at' => now()->subDays(90)])->saveQuietly();

    $this->artisan('model:prune', ['--model' => [ContactMessage::class]])->assertExitCode(0);

    expect(ContactMessage::query()->whereKey($oldSpam->id)->exists())->toBeFalse();
    expect(ContactMessage::query()->whereKey($recentSpam->id)->exists())->toBeTrue();
    expect(ContactMessage::query()->whereKey($oldGenuine->id)->exists())->toBeTrue();
});

it('registers daily database backup, weekly full backup, and retention cleanup schedules', function () {
    $events = app(Schedule::class)->events();
    $commands = collect($events)->map(fn ($event) => $event->command)->implode("\n");

    expect($commands)
        ->toContain('model:prune')
        ->toContain('backup:clean')
        ->toContain('backup:run');
});

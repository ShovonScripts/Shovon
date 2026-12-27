<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\PhpDatabaseBackup;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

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
        ->toContain('backup:clean');

    if (function_exists('proc_open')) {
        expect($commands)->toContain('backup:run');
    } else {
        expect($commands)->toContain('shovon:backup-db');
    }
});

it('sends security headers on auth and /control routes', function () {
    $owner = User::factory()->owner()->create();

    $this->get('/login')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY');

    $this->actingAs($owner)
        ->get('/control')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Content-Security-Policy-Report-Only');
});

it('creates a pure-PHP database backup archive, verifies restoration, and surfaces live status on Dashboard', function () {
    Storage::fake('local');

    $owner = User::factory()->owner()->create();
    $profile = Profile::factory()->for($owner)->create(['full_name' => 'Sample Owner']);
    $category = ProjectCategory::query()->create(['name' => 'Web', 'slug' => 'web']);

    Project::query()->create([
        'profile_id' => $profile->id,
        'project_category_id' => $category->id,
        'title' => 'Sample Draft Project',
        'slug' => 'sample-draft-project',
        'state' => 'building',
        'permission_status' => PermissionStatus::Pending->value,
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);

    $this->artisan('shovon:backup-db --verify')
        ->expectsOutputToContain('Verification passed')
        ->assertExitCode(0);

    $lastBackup = SiteSetting::getValue('last_backup');
    expect($lastBackup)->toBeArray()
        ->and($lastBackup['status'])->toBe('ok')
        ->and(Storage::disk('local')->exists($lastBackup['path']))->toBeTrue();

    $verification = app(PhpDatabaseBackup::class)->verifyArchive('local', $lastBackup['path']);
    expect($verification['tables_found'])->toBeGreaterThan(5)
        ->and($verification['restore_checked'])->toBeTrue();

    $this->actingAs($owner)
        ->get('/control')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('control/Dashboard')
            ->where('stats.drafts', 1)
            ->where('stats.projects_awaiting_permission', 1)
            ->where('stats.last_backup_status', fn ($val) => is_string($val) && str_starts_with($val, 'Healthy'))
        );
});

it('exports a portable SQL backup without ephemeral session rows and restores via shovon:restore-db', function () {
    $owner = User::factory()->owner()->create();
    Profile::factory()->for($owner)->create(['full_name' => 'Portable Owner']);

    DB::table('sessions')->insert([
        'id' => 'ephemeral-session-id',
        'user_id' => $owner->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'TestAgent',
        'payload' => base64_encode('secret-session-payload'),
        'last_activity' => now()->timestamp,
    ]);

    $sqlPath = storage_path('framework/testing/portable-backup-test.sql');
    @unlink($sqlPath);

    $this->artisan('shovon:backup-db', ['--sql' => $sqlPath])
        ->expectsOutputToContain('Portable SQL backup written')
        ->assertExitCode(0);

    $sql = file_get_contents($sqlPath);
    expect($sql)->toBeString()
        ->toContain('Portable Owner')
        ->toContain('-- (ephemeral table rows omitted: sessions)')
        ->not->toContain('ephemeral-session-id');

    // Mutate live table then restore from the portable SQL backup
    Profile::query()->update(['full_name' => 'Modified Name']);

    $this->artisan('shovon:restore-db', ['path' => $sqlPath, '--force' => true])
        ->expectsOutputToContain('Database restored')
        ->assertExitCode(0);

    expect(Profile::query()->first()?->full_name)->toBe('Portable Owner');

    @unlink($sqlPath);
});

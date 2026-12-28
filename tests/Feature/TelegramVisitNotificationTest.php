<?php

use App\Enums\RoleName;
use App\Models\ContactMessage;
use App\Models\ResumeVariant;
use App\Models\ResumeVersion;
use App\Models\User;
use App\Support\TelegramNotifier;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    config()->set('services.telegram.bot_token', 'test-token-123');
    config()->set('services.telegram.chat_id', '-1005662037811');
    config()->set('services.telegram.notify_visits', true);
    config()->set('services.telegram.notify_contact', true);
    config()->set('services.telegram.notify_downloads', true);
    config()->set('services.telegram.notify_auth', true);
    config()->set('services.telegram.notify_backups', true);
});

test('sends a telegram notification on public page visits', function (): void {
    Http::fake([
        'api.telegram.org/*' => Http::response(['ok' => true], 200),
    ]);

    $this->withHeaders([
        'Referer' => 'https://google.com/search?q=shovon',
        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/125.0.0.0',
    ])->get('/')->assertOk();

    Http::assertSent(function ($request): bool {
        return str_contains($request->url(), 'https://api.telegram.org/bottest-token-123/sendMessage')
            && $request['chat_id'] === '-1005662037811'
            && str_contains((string) $request['text'], 'Page: /')
            && str_contains((string) $request['text'], 'Referrer: google.com')
            && str_contains((string) $request['text'], 'Desktop / Chrome');
    });
});

test('sends a telegram notification on genuine contact form submission and skips spam', function (): void {
    Http::fake([
        'api.telegram.org/*' => Http::response(['ok' => true], 200),
    ]);

    Role::findOrCreate(RoleName::Owner->value);
    $owner = User::factory()->create();
    $owner->assignRole(RoleName::Owner->value);

    // Spam (honeypot filled) should not alert Telegram
    $this->post('/contact', [
        'name' => 'Spam Bot',
        'email' => 'spam@example.com',
        'message' => 'Buy cheap links now',
        'website' => 'https://spam.example',
        'form_loaded_at' => Crypt::encryptString((string) now()->subSeconds(10)->timestamp),
    ])->assertRedirect();

    Http::assertNothingSent();

    // Genuine message should alert Telegram with full content
    $this->post('/contact', [
        'name' => 'Jane Recruiter',
        'email' => 'jane@company.com',
        'company' => 'Acme Corp',
        'subject' => 'Backend Role',
        'message' => 'Would love to schedule a quick chat this week.',
        'form_loaded_at' => Crypt::encryptString((string) now()->subSeconds(10)->timestamp),
    ])->assertRedirect();

    Http::assertSent(function ($request): bool {
        return str_contains((string) $request['text'], 'New Contact Message')
            && str_contains((string) $request['text'], 'Jane Recruiter <jane@company.com>')
            && str_contains((string) $request['text'], 'Acme Corp')
            && str_contains((string) $request['text'], 'Backend Role')
            && str_contains((string) $request['text'], 'Would love to schedule a quick chat this week.');
    });

    expect(ContactMessage::query()->count())->toBe(2);
});

test('sends telegram notifications for auth and backup events', function (): void {
    Http::fake([
        'api.telegram.org/*' => Http::response(['ok' => true], 200),
    ]);

    $notifier = app(TelegramNotifier::class);
    $request = Request::create('/login', 'POST', [], [], [], [
        'REMOTE_ADDR' => '127.0.0.1',
        'HTTP_USER_AGENT' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0) Safari/604.1',
    ]);

    expect($notifier->sendAuthEvent('login', 'owner@example.com', $request))->toBeTrue();
    expect($notifier->sendAuthEvent('login_failed', 'bad@example.com', $request))->toBeTrue();
    expect($notifier->sendAuthEvent('logout', 'owner@example.com', $request))->toBeTrue();
    expect($notifier->sendBackupStatus(true, 'local', 'Backup succeeded on local'))->toBeTrue();
    expect($notifier->sendBackupStatus(false, 'local', 'Disk full'))->toBeTrue();

    Http::assertSentCount(5);
    Http::assertSent(fn ($r) => str_contains((string) $r['text'], 'Admin Sign-In') && str_contains((string) $r['text'], 'owner@example.com'));
    Http::assertSent(fn ($r) => str_contains((string) $r['text'], 'Failed Sign-In Attempt') && str_contains((string) $r['text'], 'bad@example.com'));
    Http::assertSent(fn ($r) => str_contains((string) $r['text'], 'Admin Sign-Out'));
    Http::assertSent(fn ($r) => str_contains((string) $r['text'], 'Backup Succeeded'));
    Http::assertSent(fn ($r) => str_contains((string) $r['text'], 'Backup Failed') && str_contains((string) $r['text'], 'Disk full'));
});

test('sends telegram notification for resume downloads', function (): void {
    Http::fake([
        'api.telegram.org/*' => Http::response(['ok' => true], 200),
    ]);

    $variant = new ResumeVariant(['name' => 'Full Stack Engineer']);
    $version = new ResumeVersion(['version' => 3]);
    $request = Request::create('/resume/full-stack/download', 'GET', [], [], [], [
        'REMOTE_ADDR' => '127.0.0.1',
        'HTTP_USER_AGENT' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/125.0.0.0',
    ]);

    expect(app(TelegramNotifier::class)->sendResumeDownload($variant, $version, $request))->toBeTrue();

    Http::assertSent(function ($r): bool {
        return str_contains((string) $r['text'], 'Resume Downloaded')
            && str_contains((string) $r['text'], 'Full Stack Engineer')
            && str_contains((string) $r['text'], 'v3');
    });
});

test('skips telegram notification when bot token or chat id is missing or disabled', function (): void {
    Http::fake();
    config()->set('services.telegram.chat_id', '');
    $this->get('/')->assertOk();

    config()->set('services.telegram.chat_id', '-1005662037811');
    config()->set('services.telegram.notify_visits', false);
    $this->get('/')->assertOk();

    Http::assertNothingSent();
});

test('skips telegram notification for bots and authenticated owners', function (): void {
    Http::fake();

    $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])->get('/')->assertOk();

    $user = User::factory()->create();
    $this->actingAs($user)->get('/')->assertOk();

    Http::assertNothingSent();
});

test('does not break page load if telegram api fails', function (): void {
    Http::fake([
        'api.telegram.org/*' => function (): never {
            throw new ConnectionException('Connection timed out');
        },
    ]);

    $this->get('/')->assertOk();
});

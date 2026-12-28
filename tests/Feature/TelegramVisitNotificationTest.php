<?php

use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

beforeEach(function (): void {
    config()->set('services.telegram.bot_token', 'test-token-123');
    config()->set('services.telegram.chat_id', '987654321');
    config()->set('services.telegram.notify_visits', true);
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
            && $request['chat_id'] === '987654321'
            && str_contains((string) $request['text'], 'Page: /')
            && str_contains((string) $request['text'], 'Referrer: google.com')
            && str_contains((string) $request['text'], 'Desktop / Chrome');
    });
});

test('skips telegram notification when bot token or chat id is missing', function (): void {
    Http::fake();
    config()->set('services.telegram.chat_id', '');

    $this->get('/')->assertOk();

    Http::assertNothingSent();
});

test('skips telegram notification when notify flag is disabled', function (): void {
    Http::fake();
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

<?php

namespace App\Listeners;

use App\Models\LoginEvent;
use App\Support\TelegramNotifier;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Str;

class RecordLoginEvent
{
    public function handleLogin(Login $event): void
    {
        $request = request();

        LoginEvent::query()->create([
            'user_id' => $event->user->getAuthIdentifier(),
            'email' => (string) ($event->user->email ?? ''),
            'succeeded' => true,
            'ip' => $request?->ip(),
            'user_agent' => $request?->userAgent() ? Str::limit($request->userAgent(), 500, '') : null,
        ]);

        activity('auth')
            ->causedBy($event->user)
            ->event('login')
            ->withProperties(['ip' => $request?->ip()])
            ->log('User signed in');

        app(TelegramNotifier::class)->sendAuthEvent('login', (string) ($event->user->email ?? ''), $request);
    }

    public function handleFailed(Failed $event): void
    {
        $request = request();
        $email = (string) ($event->credentials['email'] ?? $event->user?->email ?? '');

        LoginEvent::query()->create([
            'user_id' => $event->user?->getAuthIdentifier(),
            'email' => Str::lower(trim($email)),
            'succeeded' => false,
            'ip' => $request?->ip(),
            'user_agent' => $request?->userAgent() ? Str::limit($request->userAgent(), 500, '') : null,
        ]);

        activity('auth')
            ->event('login_failed')
            ->withProperties([
                'email' => Str::lower(trim($email)),
                'ip' => $request?->ip(),
            ])
            ->log('Failed sign-in attempt');

        app(TelegramNotifier::class)->sendAuthEvent('login_failed', Str::lower(trim($email)), $request);
    }

    public function handleLogout(Logout $event): void
    {
        if (! $event->user) {
            return;
        }

        activity('auth')
            ->causedBy($event->user)
            ->event('logout')
            ->withProperties(['ip' => request()?->ip()])
            ->log('User signed out');

        app(TelegramNotifier::class)->sendAuthEvent('logout', (string) ($event->user->email ?? ''), request());
    }
}

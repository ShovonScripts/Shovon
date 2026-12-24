<?php

use App\Models\LoginEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;

uses(RefreshDatabase::class);

it('records a login event and activity log on successful sign-in', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $event = LoginEvent::query()->first();

    expect($event)->not->toBeNull()
        ->and($event->user_id)->toBe($user->id)
        ->and($event->email)->toBe($user->email)
        ->and($event->succeeded)->toBeTrue()
        ->and(Activity::query()->where('event', 'login')->exists())->toBeTrue();
});

it('records a failed login event and activity log on invalid credentials', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $event = LoginEvent::query()->first();

    expect($event)->not->toBeNull()
        ->and($event->email)->toBe(strtolower($user->email))
        ->and($event->succeeded)->toBeFalse()
        ->and(Activity::query()->where('event', 'login_failed')->exists())->toBeTrue();
});

it('records an activity log entry on logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/logout');

    expect(Activity::query()->where('event', 'logout')->where('causer_id', $user->id)->exists())->toBeTrue();
});

it('prunes login events older than 180 days while keeping recent records', function () {
    $old = LoginEvent::query()->create([
        'email' => 'old@example.com',
        'succeeded' => false,
    ]);
    $old->forceFill(['created_at' => now()->subDays(181)])->save();

    $recent = LoginEvent::query()->create([
        'email' => 'recent@example.com',
        'succeeded' => true,
    ]);
    $recent->forceFill(['created_at' => now()->subDays(30)])->save();

    $this->artisan('model:prune', ['--model' => [LoginEvent::class]])
        ->assertExitCode(0);

    expect(LoginEvent::query()->whereKey($old->id)->exists())->toBeFalse()
        ->and(LoginEvent::query()->whereKey($recent->id)->exists())->toBeTrue();
});

it('redirects guests and forbids editors on activity and login history routes', function () {
    $this->get('/control/system/activity')->assertRedirect('/login');
    $this->get('/control/system/login-history')->assertRedirect('/login');

    $editor = User::factory()->withTwoFactor()->editor()->create();

    $this->actingAs($editor)->get('/control/system/activity')->assertForbidden();
    $this->actingAs($editor)->get('/control/system/login-history')->assertForbidden();
});

it('allows owners to view activity log and filter login history', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();

    LoginEvent::query()->create(['email' => 'ok@example.com', 'succeeded' => true]);
    LoginEvent::query()->create(['email' => 'bad@example.com', 'succeeded' => false]);

    activity('auth')->causedBy($owner)->event('login')->log('User signed in');

    $this->actingAs($owner)
        ->get('/control/system/activity')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('control/system/Activity')
            ->has('activities.data', 1)
        );

    $this->actingAs($owner)
        ->get('/control/system/login-history?status=failed')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('control/system/LoginHistory')
            ->has('events.data', 1)
            ->where('events.data.0.email', 'bad@example.com')
        );
});

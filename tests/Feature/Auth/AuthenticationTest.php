<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the login screen', function () {
    $this->get('/login')->assertOk();
});

it('authenticates users and redirects to /control', function () {
    $user = User::factory()->withTwoFactor()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    // Confirmed 2FA redirects to the two-factor challenge before granting full session.
    $response->assertRedirect(route('two-factor.login', absolute: false));
    $this->assertGuest();

    // A user without 2FA logs in and is redirected to /control (which redirects to security settings).
    $plainUser = User::factory()->create();
    $loginResponse = $this->post('/login', [
        'email' => $plainUser->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($plainUser);
    $loginResponse->assertRedirect(route('control.dashboard', absolute: false));
});

it('does not authenticate users with an invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

it('rate limits login attempts after five failures', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);
    }

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertStatus(429);
});

it('allows users to logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});

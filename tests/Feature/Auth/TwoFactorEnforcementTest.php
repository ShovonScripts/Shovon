<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects users without MFA from /control to security settings', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/control')
        ->assertRedirect(route('security.edit'));
});

it('redirects users with unconfirmed two-factor secret from /control', function () {
    $user = User::factory()->create([
        'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'),
        'two_factor_confirmed_at' => null,
    ]);

    $this->actingAs($user)
        ->get('/control')
        ->assertRedirect(route('security.edit'));
});

it('allows users with confirmed two-factor authentication to access /control', function () {
    $user = User::factory()->withTwoFactor()->owner()->create();

    $this->actingAs($user)
        ->get('/control')
        ->assertOk();
});

it('allows users with a registered passkey to access /control', function () {
    $user = User::factory()->owner()->create();
    $user->passkeys()->create([
        'name' => 'Laptop Passkey',
        'credential_id' => 'sample-credential-id-1',
        'credential' => ['id' => 'sample-credential-id-1'],
    ]);

    $this->actingAs($user)
        ->get('/control')
        ->assertOk();
});

it('renders the two-factor challenge and rate limits repeated attempts', function () {
    $user = User::factory()->withTwoFactor()->create();

    $this->withSession([
        'login.id' => $user->id,
        'login.remember' => false,
    ])->get('/two-factor-challenge')->assertOk();

    for ($i = 0; $i < 5; $i++) {
        $this->withSession([
            'login.id' => $user->id,
            'login.remember' => false,
        ])->post('/two-factor-challenge', [
            'code' => '000000',
        ]);
    }

    $this->withSession([
        'login.id' => $user->id,
        'login.remember' => false,
    ])->post('/two-factor-challenge', [
        'code' => '000000',
    ])->assertStatus(429);
});

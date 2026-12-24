<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests from /control to the login page', function () {
    $this->get('/control')->assertRedirect('/login');
});

it('redirects authenticated users without MFA from /control to security settings', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/control')
        ->assertRedirect(route('security.edit'));
});

it('allows authenticated owners with confirmed 2FA to visit /control', function () {
    $user = User::factory()->withTwoFactor()->owner()->create();

    $this->actingAs($user)
        ->get('/control')
        ->assertOk();
});

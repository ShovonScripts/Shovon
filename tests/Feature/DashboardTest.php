<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests from /control to the login page', function () {
    $this->get('/control')->assertRedirect('/login');
});

it('forbids authenticated users without an admin role from visiting /control', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/control')
        ->assertForbidden();
});

it('allows authenticated owners without MFA to visit /control', function () {
    $user = User::factory()->owner()->create();

    $this->actingAs($user)
        ->get('/control')
        ->assertOk();
});

it('allows authenticated owners with confirmed 2FA to visit /control', function () {
    $user = User::factory()->withTwoFactor()->owner()->create();

    $this->actingAs($user)
        ->get('/control')
        ->assertOk();
});

<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('creates a single verified owner account interactively', function () {
    $this->artisan('shovon:create-owner')
        ->expectsQuestion('Owner name', 'Johirul Islam Shovon')
        ->expectsQuestion('Owner email address', 'owner@example.com')
        ->expectsQuestion('Password (minimum 12 characters)', 'VeryStrongPassphrase123!')
        ->expectsQuestion('Confirm password', 'VeryStrongPassphrase123!')
        ->assertExitCode(0);

    $owner = User::query()->where('email', 'owner@example.com')->first();

    expect($owner)->not->toBeNull()
        ->and($owner->email_verified_at)->not->toBeNull()
        ->and(Hash::check('VeryStrongPassphrase123!', $owner->password))->toBeTrue();
});

it('refuses to create another owner when a user already exists', function () {
    User::factory()->create();

    $this->artisan('shovon:create-owner')
        ->assertExitCode(1);

    expect(User::query()->count())->toBe(1);
});

it('rejects weak or mismatched passwords', function () {
    $this->artisan('shovon:create-owner', [
        '--name' => 'Johirul Islam Shovon',
        '--email' => 'owner@example.com',
    ])
        ->expectsQuestion('Password (minimum 12 characters)', 'short')
        ->expectsQuestion('Confirm password', 'different')
        ->assertExitCode(1);

    expect(User::query()->count())->toBe(0);
});

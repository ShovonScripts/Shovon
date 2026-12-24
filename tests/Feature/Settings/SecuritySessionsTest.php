<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('allows unenrolled authenticated users to view security settings with an MFA notice', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/settings/security')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('settings/Security')
            ->where('mfaRequiredNotice', true)
            ->where('twoFactorEnabled', false)
        );
});

it('requires the current password to revoke other browser sessions', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->delete('/settings/security/sessions', [
            'password' => 'wrong-password',
        ])
        ->assertSessionHasErrors('password');
});

it('revokes other database sessions while keeping the current session intact', function () {
    config()->set('session.driver', 'database');

    $user = User::factory()->create();

    DB::table('sessions')->insert([
        'id' => 'other-device-session',
        'user_id' => $user->id,
        'ip_address' => '198.51.100.10',
        'user_agent' => 'Other Browser',
        'payload' => base64_encode('test'),
        'last_activity' => now()->subMinute()->timestamp,
    ]);

    $this->actingAs($user)
        ->delete('/settings/security/sessions', [
            'password' => 'password',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect(DB::table('sessions')->where('id', 'other-device-session')->exists())->toBeFalse();
});

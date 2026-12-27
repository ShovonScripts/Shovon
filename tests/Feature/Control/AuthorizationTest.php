<?php

use App\Enums\RoleName;
use App\Models\User;
use App\Policies\ContentPolicy;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('seeds both owner and editor roles idempotently', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(RoleSeeder::class);

    expect(User::query()->count())->toBe(0)
        ->and(Role::query()->pluck('name')->sort()->values()->all())
        ->toBe([RoleName::Editor->value, RoleName::Owner->value]);
});

it('assigns the owner role when running shovon:create-owner', function () {
    $this->artisan('shovon:create-owner', [
        '--name' => 'Johirul Islam Shovon',
        '--email' => 'owner@example.com',
    ])
        ->expectsQuestion('Password (minimum 12 characters)', 'VeryStrongPassphrase123!')
        ->expectsQuestion('Confirm password', 'VeryStrongPassphrase123!')
        ->assertExitCode(0);

    $owner = User::query()->where('email', 'owner@example.com')->firstOrFail();

    expect($owner->isOwner())->toBeTrue();
});

it('redirects guests away from /control routes', function () {
    $this->get('/control')->assertRedirect('/login');
    $this->get('/control/system/settings')->assertRedirect('/login');
});

it('forbids users with no role from accessing /control even with MFA', function () {
    $user = User::factory()->withTwoFactor()->create();

    $this->actingAs($user)
        ->get('/control')
        ->assertForbidden();
});

it('allows editors to access /control dashboard but forbids owner-only system routes', function () {
    $editor = User::factory()->withTwoFactor()->editor()->create();

    $this->actingAs($editor)
        ->get('/control')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('control/Dashboard')
            ->where('isOwner', false)
            ->where('auth.user.roles', ['editor'])
        );

    $this->actingAs($editor)
        ->get('/control/system/settings')
        ->assertForbidden();
});

it('allows owners to access both /control dashboard and system settings without leaking secrets', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();

    $this->actingAs($owner)
        ->get('/control')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('control/Dashboard')
            ->where('isOwner', true)
            ->where('auth.user.roles', ['owner'])
            ->missing('auth.user.password')
            ->missing('auth.user.remember_token')
            ->missing('auth.user.two_factor_secret')
            ->missing('auth.user.two_factor_recovery_codes')
        );

    $this->actingAs($owner)
        ->get('/control/system/settings')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('control/system/Settings'));
});

it('enforces the owner/editor permission matrix via Gates and ContentPolicy', function () {
    $owner = User::factory()->owner()->create();
    $editor = User::factory()->editor()->create();
    $dummy = User::factory()->create();

    $policy = new class extends ContentPolicy {};

    // Editor abilities
    expect(Gate::forUser($editor)->allows('manage-content'))->toBeTrue()
        ->and(Gate::forUser($editor)->allows('publish-content'))->toBeFalse()
        ->and(Gate::forUser($editor)->allows('delete-content'))->toBeFalse()
        ->and(Gate::forUser($editor)->allows('manage-resume-versions'))->toBeFalse()
        ->and(Gate::forUser($editor)->allows('manage-inbox'))->toBeFalse()
        ->and(Gate::forUser($editor)->allows('manage-system'))->toBeFalse()
        ->and($policy->viewAny($editor))->toBeTrue()
        ->and($policy->view($editor, $dummy))->toBeTrue()
        ->and($policy->create($editor))->toBeTrue()
        ->and($policy->update($editor, $dummy))->toBeTrue()
        ->and($policy->publish($editor, $dummy))->toBeFalse()
        ->and($policy->delete($editor, $dummy))->toBeFalse()
        ->and($policy->restore($editor, $dummy))->toBeFalse()
        ->and($policy->forceDelete($editor, $dummy))->toBeFalse();

    // Owner abilities
    expect(Gate::forUser($owner)->allows('manage-content'))->toBeTrue()
        ->and(Gate::forUser($owner)->allows('publish-content'))->toBeTrue()
        ->and(Gate::forUser($owner)->allows('delete-content'))->toBeTrue()
        ->and(Gate::forUser($owner)->allows('manage-resume-versions'))->toBeTrue()
        ->and(Gate::forUser($owner)->allows('manage-inbox'))->toBeTrue()
        ->and(Gate::forUser($owner)->allows('manage-system'))->toBeTrue()
        ->and($policy->publish($owner, $dummy))->toBeTrue()
        ->and($policy->delete($owner, $dummy))->toBeTrue()
        ->and($policy->restore($owner, $dummy))->toBeTrue()
        ->and($policy->forceDelete($owner, $dummy))->toBeTrue();
});

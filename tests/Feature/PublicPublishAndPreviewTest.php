<?php

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('distinguishes published() and publiclyAccessible() scopes properly', function () {
    $profile = Profile::factory()->create();

    $public = $profile->experiences()->create([
        'organization' => 'Public Org',
        'title' => 'Public Role',
        'started_on' => '2024-01-01',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->subMinute(),
    ]);

    $unlisted = $profile->experiences()->create([
        'organization' => 'Unlisted Org',
        'title' => 'Unlisted Role',
        'started_on' => '2024-01-01',
        'status' => 'published',
        'visibility' => 'unlisted',
        'published_at' => now()->subMinute(),
    ]);

    $draft = $profile->experiences()->create([
        'organization' => 'Draft Org',
        'title' => 'Draft Role',
        'started_on' => '2024-01-01',
        'status' => 'draft',
        'visibility' => 'public',
    ]);

    $private = $profile->experiences()->create([
        'organization' => 'Private Org',
        'title' => 'Private Role',
        'started_on' => '2024-01-01',
        'status' => 'published',
        'visibility' => 'private',
        'published_at' => now()->subMinute(),
    ]);

    expect($profile->experiences()->published()->pluck('id')->all())->toBe([$public->id])
        ->and($profile->experiences()->publiclyAccessible()->pluck('id')->sort()->values()->all())->toBe([$public->id, $unlisted->id])
        ->and($public->isPubliclyVisible())->toBeTrue()
        ->and($unlisted->isPubliclyVisible())->toBeFalse()
        ->and($draft->isPubliclyVisible())->toBeFalse()
        ->and($private->isPubliclyVisible())->toBeFalse();
});

it('redirects guests and forbids users without role from previewing unpublished content', function () {
    $profile = Profile::factory()->create();
    $exp = $profile->experiences()->create([
        'organization' => 'Secret Org',
        'title' => 'Draft Role',
        'started_on' => '2024-01-01',
        'status' => 'draft',
        'visibility' => 'private',
    ]);

    $this->get("/control/preview/experience/{$exp->id}")->assertRedirect('/login');

    $noRoleUser = User::factory()->withTwoFactor()->create();
    $this->actingAs($noRoleUser)
        ->get("/control/preview/experience/{$exp->id}")
        ->assertForbidden();
});

it('allows signed-in owners and editors to preview unpublished content with noindex banner', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $profile = Profile::factory()->for($owner)->create();

    $exp = $profile->experiences()->create([
        'organization' => 'Sample Organization',
        'title' => 'Draft Experience Title',
        'started_on' => '2024-01-01',
        'status' => 'draft',
        'visibility' => 'private',
    ]);

    $this->actingAs($owner)
        ->get("/control/preview/experience/{$exp->id}")
        ->assertOk()
        ->assertSee('noindex, nofollow')
        ->assertSee('Preview mode — not publicly visible')
        ->assertSee('Draft Experience Title');

    $this->actingAs($editor)
        ->get("/control/preview/experience/{$exp->id}")
        ->assertOk()
        ->assertSee('Draft Experience Title');

    $this->actingAs($owner)
        ->get('/control/preview/unknown/1')
        ->assertNotFound();
});

<?php

use App\Models\Profile;
use App\Models\Revision;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('captures a revision on update and restores previous data for owner', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();

    $profile = Profile::factory()->for($owner)->create([
        'headline' => 'Original Headline',
    ]);

    $this->actingAs($owner);
    $profile->update(['headline' => 'Changed Headline']);

    $revision = Revision::query()->firstOrFail();
    expect($revision->revisionable_type)->toBe('profile');
    expect($revision->data['headline'])->toBe('Original Headline');

    // Editor cannot view or restore revisions
    $this->actingAs($editor)->get('/control/system/revisions')->assertForbidden();
    $this->actingAs($editor)->post("/control/system/revisions/{$revision->id}/restore")->assertForbidden();

    // Owner restores previous headline
    $this->actingAs($owner)
        ->post("/control/system/revisions/{$revision->id}/restore")
        ->assertRedirect();

    expect($profile->fresh()->headline)->toBe('Original Headline');
    // Pre-restore state is also preserved as a new revision
    expect(Revision::query()->count())->toBe(2);
});

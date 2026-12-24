<?php

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Achievement;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests from career routes', function () {
    $this->get('/control/career/experience')->assertRedirect('/login');
    $this->get('/control/career/education')->assertRedirect('/login');
    $this->get('/control/career/certifications')->assertRedirect('/login');
    $this->get('/control/career/achievements')->assertRedirect('/login');
});

it('allows owners to CRUD and publish experience with responsibilities and outcomes', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    Profile::factory()->for($owner)->create();

    $this->actingAs($owner)
        ->post('/control/career/experience', [
            'organization' => 'Sample Organization',
            'title' => 'Sample Role',
            'started_on' => '2024-01-01',
            'ended_on' => null,
            'summary' => 'Sample summary',
            'status' => 'published',
            'visibility' => 'public',
            'responsibilities' => [
                ['type' => 'responsibility', 'body' => 'Sample responsibility'],
                ['type' => 'outcome', 'body' => 'Sample outcome'],
            ],
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $exp = Experience::query()->firstOrFail();

    expect($exp->responsibilities()->count())->toBe(2)
        ->and($exp->status)->toBe(PublishStatus::Published)
        ->and($exp->visibility)->toBe(Visibility::Public);

    $this->actingAs($owner)
        ->delete("/control/career/experience/{$exp->id}")
        ->assertRedirect();

    expect(Experience::query()->whereKey($exp->id)->exists())->toBeFalse()
        ->and(Experience::withTrashed()->whereKey($exp->id)->exists())->toBeTrue();
});

it('forbids editors from publishing or deleting career entries', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $profile = Profile::factory()->for($owner)->create();

    // Editor can save draft.
    $this->actingAs($editor)
        ->post('/control/career/education', [
            'institution' => 'Sample University',
            'qualification' => 'Sample Degree',
            'status' => 'draft',
            'visibility' => 'private',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $edu = Education::query()->firstOrFail();

    // Editor cannot publish.
    $this->actingAs($editor)
        ->post('/control/career/education', [
            'institution' => 'Sample University',
            'qualification' => 'Sample Degree',
            'status' => 'published',
            'visibility' => 'public',
        ])
        ->assertForbidden();

    // Editor cannot delete.
    $this->actingAs($editor)
        ->delete("/control/career/education/{$edu->id}")
        ->assertForbidden();

    // Certifications & Achievements also enforce owner-only delete/publish.
    $cert = $profile->certifications()->create([
        'name' => 'Sample Cert',
        'issuer' => 'Sample Issuer',
        'status' => 'draft',
        'visibility' => 'private',
    ]);
    $ach = $profile->achievements()->create([
        'title' => 'Sample Award',
        'status' => 'draft',
        'visibility' => 'private',
    ]);

    $this->actingAs($editor)->delete("/control/career/certifications/{$cert->id}")->assertForbidden();
    $this->actingAs($editor)->delete("/control/career/achievements/{$ach->id}")->assertForbidden();

    $this->actingAs($owner)->delete("/control/career/certifications/{$cert->id}")->assertRedirect();
    $this->actingAs($owner)->delete("/control/career/achievements/{$ach->id}")->assertRedirect();

    expect(Certification::query()->count())->toBe(0)
        ->and(Achievement::query()->count())->toBe(0);
});

it('filters records properly through the published() scope', function () {
    $profile = Profile::factory()->create();

    $visible = $profile->experiences()->create([
        'organization' => 'Public Org',
        'title' => 'Visible Role',
        'started_on' => '2024-01-01',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->subMinute(),
    ]);

    // Draft
    $profile->experiences()->create([
        'organization' => 'Draft Org',
        'title' => 'Draft Role',
        'started_on' => '2024-01-01',
        'status' => 'draft',
        'visibility' => 'public',
    ]);

    // Private
    $profile->experiences()->create([
        'organization' => 'Private Org',
        'title' => 'Private Role',
        'started_on' => '2024-01-01',
        'status' => 'published',
        'visibility' => 'private',
        'published_at' => now()->subMinute(),
    ]);

    // Scheduled in the future
    $profile->experiences()->create([
        'organization' => 'Future Org',
        'title' => 'Future Role',
        'started_on' => '2024-01-01',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->addDay(),
    ]);

    expect(Experience::query()->published()->pluck('id')->all())->toBe([$visible->id]);
});

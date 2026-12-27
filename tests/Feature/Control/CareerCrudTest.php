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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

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

it('uploads, renders, updates alt text, rejects SVGs, and removes education logo and campus images', function () {
    Storage::fake('public');
    $owner = User::factory()->withTwoFactor()->owner()->create();
    Profile::factory()->for($owner)->create();

    $logo = UploadedFile::fake()->image('university-logo.png', 512, 512);
    $campus = UploadedFile::fake()->image('university-campus.jpg', 1200, 750);

    $this->actingAs($owner)
        ->post('/control/career/education', [
            'institution' => 'Sample University',
            'qualification' => 'B.Sc. in Computer Science',
            'field' => 'Software Systems',
            'started_on' => '2020-01-01',
            'ended_on' => '2024-01-01',
            'result' => 'First Class',
            'status' => 'published',
            'visibility' => 'public',
            'logo' => $logo,
            'logo_alt' => 'Sample University crest',
            'campus' => $campus,
            'campus_alt' => 'Sample University courtyard',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $education = Education::query()->firstOrFail();
    $logoMedia = $education->getFirstMedia('logo');
    $campusMedia = $education->getFirstMedia('campus');

    expect($logoMedia)->not->toBeNull()
        ->and($logoMedia->hasGeneratedConversion('webp'))->toBeTrue()
        ->and($logoMedia->getCustomProperty('alt'))->toBe('Sample University crest')
        ->and($campusMedia)->not->toBeNull()
        ->and($campusMedia->hasGeneratedConversion('webp'))->toBeTrue()
        ->and($campusMedia->getCustomProperty('alt'))->toBe('Sample University courtyard');

    // Control Center Inertia props expose both images.
    $this->actingAs($owner)
        ->get('/control/career/education')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('control/career/Education')
            ->has('items', 1)
            ->where('items.0.logo_alt', 'Sample University crest')
            ->where('items.0.campus_alt', 'Sample University courtyard')
        );

    // Public /about renders logo badge, zoomable campus photo with WebP source, and real dimensions.
    $this->get('/about')
        ->assertOk()
        ->assertSee('Sample University crest')
        ->assertSee('Sample University courtyard')
        ->assertSee('Inspect image: Sample University courtyard')
        ->assertSee('width="512"', false)
        ->assertSee('height="512"', false)
        ->assertSee('width="1200"', false)
        ->assertSee('height="750"', false)
        ->assertSee('type="image/webp"', false);

    // Preview route renders both images as well.
    $this->actingAs($owner)
        ->get("/control/preview/education/{$education->id}")
        ->assertOk()
        ->assertSee('Sample University crest')
        ->assertSee('Sample University courtyard');

    // SVG uploads are rejected for both slots.
    $svg = UploadedFile::fake()->createWithContent('bad.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
    $this->actingAs($owner)
        ->post('/control/career/education', [
            'institution' => 'Another Institute',
            'qualification' => 'Diploma',
            'status' => 'draft',
            'visibility' => 'private',
            'logo' => $svg,
            'campus' => $svg,
        ])
        ->assertSessionHasErrors(['logo', 'campus']);

    // Replace campus image and update logo alt text via POST + _method=put (matching Inertia forceFormData).
    $this->actingAs($owner)
        ->post("/control/career/education/{$education->id}", [
            '_method' => 'put',
            'institution' => 'Sample University',
            'qualification' => 'B.Sc. in Computer Science',
            'status' => 'published',
            'visibility' => 'public',
            'logo_alt' => 'Updated crest alt',
            'campus' => UploadedFile::fake()->image('campus-v2.jpg', 1200, 750),
            'campus_alt' => 'Updated campus courtyard',
            'remove_logo' => false,
            'remove_campus' => false,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $education->refresh();
    expect($education->getFirstMedia('logo')?->getCustomProperty('alt'))->toBe('Updated crest alt')
        ->and($education->getFirstMedia('campus')?->getCustomProperty('alt'))->toBe('Updated campus courtyard')
        ->and($education->getMedia('campus'))->toHaveCount(1);

    // Remove campus image cleanly.
    $this->actingAs($owner)
        ->put("/control/career/education/{$education->id}", [
            'institution' => 'Sample University',
            'qualification' => 'B.Sc. in Computer Science',
            'status' => 'published',
            'visibility' => 'public',
            'logo_alt' => 'Updated crest alt',
            'remove_logo' => false,
            'remove_campus' => true,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $education->refresh();
    expect($education->getFirstMedia('logo')?->getCustomProperty('alt'))->toBe('Updated crest alt')
        ->and($education->getFirstMedia('campus'))->toBeNull();
});

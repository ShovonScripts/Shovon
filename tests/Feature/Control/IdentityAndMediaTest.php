<?php

use App\Models\Profile;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('redirects guests from identity and media routes', function () {
    $this->get('/control/identity/profile')->assertRedirect('/login');
    $this->get('/control/identity/social-links')->assertRedirect('/login');
    $this->get('/control/site/media')->assertRedirect('/login');
});

it('creates and updates the owner profile and uploads a portrait photo', function () {
    Storage::fake('public');
    $owner = User::factory()->withTwoFactor()->owner()->create();

    $this->actingAs($owner)
        ->post('/control/identity/profile', [
            'full_name' => 'Sample Owner',
            'headline' => 'Sample Headline',
            'city' => 'Dhaka',
            'country' => 'Bangladesh',
            'portrait' => UploadedFile::fake()->image('portrait.jpg', 400, 400),
            'portrait_alt' => 'Sample portrait alt',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $profile = Profile::query()->where('user_id', $owner->id)->firstOrFail();

    expect($profile->slug)->toBe('sample-owner')
        ->and($profile->headline)->toBe('Sample Headline')
        ->and($profile->getFirstMedia('portrait'))->not->toBeNull()
        ->and($profile->getFirstMedia('portrait')->getCustomProperty('alt'))->toBe('Sample portrait alt');
});

it('rejects SVG portrait uploads', function () {
    Storage::fake('public');
    $owner = User::factory()->withTwoFactor()->owner()->create();

    $svg = UploadedFile::fake()->createWithContent('bad.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');

    $this->actingAs($owner)
        ->post('/control/identity/profile', [
            'full_name' => 'Sample Owner',
            'headline' => 'Sample Headline',
            'portrait' => $svg,
        ])
        ->assertSessionHasErrors('portrait');
});

it('allows editors to create and update social links but forbids deleting them', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $profile = Profile::factory()->for($editor)->create();
    $link = SocialLink::factory()->for($profile)->create();

    $this->actingAs($editor)
        ->post('/control/identity/social-links', [
            'platform' => 'LinkedIn',
            'url' => 'https://example.com/in/sample',
            'sort_order' => 1,
            'is_visible' => true,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $this->actingAs($editor)
        ->delete("/control/identity/social-links/{$link->id}")
        ->assertForbidden();

    $this->actingAs($owner)
        ->delete("/control/identity/social-links/{$link->id}")
        ->assertRedirect();

    expect(SocialLink::query()->whereKey($link->id)->exists())->toBeFalse();
});

it('uploads media to private local disk, rejects SVG, and updates alt text', function () {
    Storage::fake('local');
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create();

    $svg = UploadedFile::fake()->createWithContent('evil.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
    $this->actingAs($owner)
        ->post('/control/site/media', [
            'file' => $svg,
            'alt' => 'Bad SVG',
        ])
        ->assertSessionHasErrors('file');

    $this->actingAs($owner)
        ->post('/control/site/media', [
            'file' => UploadedFile::fake()->image('sample.png', 300, 200),
            'alt' => 'Initial alt',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $media = $profile->getFirstMedia('library');

    expect($media)->not->toBeNull()
        ->and($media->disk)->toBe('local')
        ->and($media->file_name)->not->toBe('sample.png')
        ->and($media->getCustomProperty('alt'))->toBe('Initial alt');

    $this->actingAs($owner)
        ->patch("/control/site/media/{$media->id}", ['alt' => 'Updated alt'])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect($media->fresh()->getCustomProperty('alt'))->toBe('Updated alt');
});

it('blocks deleting media that is currently in use and forbids editors from deleting', function () {
    Storage::fake('public');
    Storage::fake('local');
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $profile = Profile::factory()->for($owner)->create();

    $portrait = $profile->addMedia(UploadedFile::fake()->image('portrait.jpg', 200, 200))
        ->toMediaCollection('portrait');

    $libraryFile = $profile->addMedia(UploadedFile::fake()->image('library.png', 200, 200))
        ->toMediaCollection('library', 'local');

    // In-use media cannot be deleted even by owner.
    $this->actingAs($owner)
        ->delete("/control/site/media/{$portrait->id}")
        ->assertSessionHasErrors('media');

    expect($portrait->fresh())->not->toBeNull();

    // Editor cannot delete unused media.
    $this->actingAs($editor)
        ->delete("/control/site/media/{$libraryFile->id}")
        ->assertForbidden();

    // Owner can delete unused library media.
    $this->actingAs($owner)
        ->delete("/control/site/media/{$libraryFile->id}")
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect($libraryFile->fresh())->toBeNull();
});

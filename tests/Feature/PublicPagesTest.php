<?php

use App\Models\Profile;
use App\Models\SocialLink;
use App\ViewModels\PublicNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('never leaks draft, private, unlisted, archived, scheduled, or hidden records on public pages', function () {
    $profile = Profile::factory()->create([
        'full_name' => 'Sample Public Name',
        'headline' => 'Sample Public Headline',
    ]);

    SocialLink::factory()->for($profile)->create([
        'platform' => 'Public Link',
        'url' => 'https://public-social.example.com',
        'is_visible' => true,
    ]);

    SocialLink::factory()->for($profile)->create([
        'platform' => 'LEAK_HIDDEN_SOCIAL',
        'url' => 'https://hidden-social.example.com',
        'is_visible' => false,
    ]);

    // Experience sentinels
    $profile->experiences()->create([
        'organization' => 'LEAK_DRAFT_ORG',
        'title' => 'LEAK_DRAFT_EXP',
        'started_on' => '2024-01-01',
        'status' => 'draft',
        'visibility' => 'public',
    ]);
    $profile->experiences()->create([
        'organization' => 'LEAK_PRIVATE_ORG',
        'title' => 'LEAK_PRIVATE_EXP',
        'started_on' => '2024-01-01',
        'status' => 'published',
        'visibility' => 'private',
        'published_at' => now()->subMinute(),
    ]);
    $profile->experiences()->create([
        'organization' => 'LEAK_UNLISTED_ORG',
        'title' => 'LEAK_UNLISTED_EXP',
        'started_on' => '2024-01-01',
        'status' => 'published',
        'visibility' => 'unlisted',
        'published_at' => now()->subMinute(),
    ]);
    $profile->experiences()->create([
        'organization' => 'LEAK_FUTURE_ORG',
        'title' => 'LEAK_FUTURE_EXP',
        'started_on' => '2024-01-01',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->addDay(),
    ]);
    $profile->experiences()->create([
        'organization' => 'LEAK_ARCHIVED_ORG',
        'title' => 'LEAK_ARCHIVED_EXP',
        'started_on' => '2024-01-01',
        'status' => 'archived',
        'visibility' => 'public',
        'published_at' => now()->subDay(),
    ]);

    // Education, Certification, Achievement sentinels
    $profile->educations()->create([
        'institution' => 'LEAK_PRIVATE_EDU',
        'qualification' => 'Sample Qualification',
        'status' => 'published',
        'visibility' => 'private',
        'published_at' => now()->subMinute(),
    ]);
    $profile->certifications()->create([
        'name' => 'LEAK_UNLISTED_CERT',
        'issuer' => 'Sample Issuer',
        'status' => 'published',
        'visibility' => 'unlisted',
        'published_at' => now()->subMinute(),
    ]);
    $profile->achievements()->create([
        'title' => 'LEAK_FUTURE_ACH',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->addWeek(),
    ]);

    $sentinels = [
        'LEAK_HIDDEN_SOCIAL',
        'https://hidden-social.example.com',
        'LEAK_DRAFT_EXP',
        'LEAK_DRAFT_ORG',
        'LEAK_PRIVATE_EXP',
        'LEAK_UNLISTED_EXP',
        'LEAK_FUTURE_EXP',
        'LEAK_ARCHIVED_EXP',
        'LEAK_PRIVATE_EDU',
        'LEAK_UNLISTED_CERT',
        'LEAK_FUTURE_ACH',
    ];

    foreach (['/', '/about', '/experience'] as $uri) {
        $response = $this->get($uri)->assertOk()->assertDontSee('data-page=');

        foreach ($sentinels as $sentinel) {
            $response->assertDontSee($sentinel);
        }
    }
});

it('renders published profile, experience (limit 3 on home, all on /experience), education, certifications, and achievements without JS', function () {
    $profile = Profile::factory()->create([
        'full_name' => 'Sample Owner Name',
        'headline' => 'Sample Role Headline',
        'long_bio' => "First sample paragraph.\nSecond sample paragraph.",
    ]);

    SocialLink::factory()->for($profile)->create([
        'platform' => 'Sample Social',
        'url' => 'https://example.com/social',
        'is_visible' => true,
    ]);

    for ($i = 1; $i <= 4; $i++) {
        $exp = $profile->experiences()->create([
            'organization' => "Sample Org {$i}",
            'title' => "Sample Role {$i}",
            'started_on' => now()->subYears(5 - $i)->toDateString(),
            'status' => 'published',
            'visibility' => 'public',
            'published_at' => now()->subMinute(),
            'sort_order' => $i,
        ]);
        $exp->responsibilities()->create([
            'type' => 'responsibility',
            'body' => "Sample responsibility {$i}",
            'sort_order' => 0,
        ]);
    }

    $profile->educations()->create([
        'institution' => 'Sample University',
        'qualification' => 'Sample Degree',
        'field' => 'Sample Field',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->subMinute(),
    ]);

    $profile->certifications()->create([
        'name' => 'Sample Certification',
        'issuer' => 'Sample Issuer',
        'credential_url' => 'https://example.com/cert',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->subMinute(),
    ]);

    $profile->achievements()->create([
        'title' => 'Sample Achievement',
        'awarded_by' => 'Sample Committee',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->subMinute(),
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Sample Owner Name')
        ->assertSee('Sample Role 1')
        ->assertSee('Sample Role 3')
        ->assertDontSee('Sample Role 4')
        ->assertSee('Full timeline')
        ->assertSee('rel="noopener noreferrer"', false)
        ->assertSee('Sample Achievement');

    $this->get('/experience')
        ->assertOk()
        ->assertSee('Sample Role 1')
        ->assertSee('Sample Role 4')
        ->assertSee('Sample responsibility 4');

    $this->get('/about')
        ->assertOk()
        ->assertSee('First sample paragraph.')
        ->assertSee('Sample University')
        ->assertSee('Sample Certification')
        ->assertSee('Sample Achievement')
        ->assertSee('rel="noopener noreferrer"', false);
});

it('shows navigation items only when their pages have published content', function () {
    expect(PublicNavigation::items())->toBe([]);

    $profile = Profile::factory()->create();

    $labelsWithProfile = collect(PublicNavigation::items())->pluck('label')->all();
    expect($labelsWithProfile)->toBe(['About']);

    $profile->experiences()->create([
        'organization' => 'Sample Org',
        'title' => 'Sample Role',
        'started_on' => '2024-01-01',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->subMinute(),
    ]);

    $labelsWithExperience = collect(PublicNavigation::items())->pluck('label')->all();
    expect($labelsWithExperience)->toBe(['About', 'Experience']);
});

<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Achievement;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ResumeItem;
use App\Models\ResumeVariant;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests from resume preview', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create();
    $variant = ResumeVariant::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Private CV',
        'slug' => 'private-cv',
        'visibility' => Visibility::Private->value,
        'template' => 'ats-classic',
    ]);

    $this->get("/control/resume/variants/{$variant->id}/preview")->assertRedirect('/login');
});

it('renders a single-column ATS live preview with grouped skills and omits empty sections', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create([
        'full_name' => 'Sample Owner',
        'headline' => 'Full-Stack Developer',
        'public_email' => 'sample@example.test',
        'city' => 'Dhaka',
        'country' => 'Bangladesh',
    ]);

    $category = SkillCategory::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Software Engineering',
        'slug' => 'software-engineering',
        'visibility' => Visibility::Public->value,
    ]);
    $skill = Skill::query()->create([
        'skill_category_id' => $category->id,
        'name' => 'Laravel',
        'slug' => 'laravel',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $exp = Experience::query()->create([
        'profile_id' => $profile->id,
        'organization' => 'Sample Corp',
        'title' => 'Lead Engineer',
        'started_on' => now()->subYears(2)->toDateString(),
        'summary' => 'Original summary text.',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);
    $exp->responsibilities()->create([
        'type' => 'outcome',
        'body' => 'Shipped core platform modules',
        'sort_order' => 1,
    ]);

    $projectCategory = ProjectCategory::query()->create(['name' => 'Web', 'slug' => 'web']);
    $project = Project::query()->create([
        'profile_id' => $profile->id,
        'project_category_id' => $projectCategory->id,
        'title' => 'Sample Case Study',
        'slug' => 'sample-case-study',
        'outcome_line' => 'Reduced manual processing time.',
        'state' => 'live',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $variant = ResumeVariant::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Full-Stack Resume',
        'slug' => 'full-stack-resume',
        'summary' => 'Tailored summary statement.',
        'visibility' => Visibility::Private->value,
        'template' => 'ats-classic',
    ]);

    ResumeItem::query()->create([
        'resume_variant_id' => $variant->id,
        'itemable_type' => 'skill',
        'itemable_id' => $skill->id,
        'section' => 'skills',
        'sort_order' => 10,
    ]);
    ResumeItem::query()->create([
        'resume_variant_id' => $variant->id,
        'itemable_type' => 'experience',
        'itemable_id' => $exp->id,
        'section' => 'experience',
        'override_text' => 'Custom variant wording.',
        'sort_order' => 10,
    ]);
    ResumeItem::query()->create([
        'resume_variant_id' => $variant->id,
        'itemable_type' => 'project',
        'itemable_id' => $project->id,
        'section' => 'projects',
        'sort_order' => 10,
    ]);

    $response = $this->actingAs($owner)
        ->get("/control/resume/variants/{$variant->id}/preview");

    $response->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
        ->assertSee('Sample Owner')
        ->assertSee('Tailored summary statement.')
        ->assertSee('Software Engineering:')
        ->assertSee('Laravel')
        ->assertSee('Lead Engineer')
        ->assertSee('Custom variant wording.')
        ->assertDontSee('Original summary text.')
        ->assertSee('Shipped core platform modules')
        ->assertSee('Sample Case Study')
        // Empty sections are omitted
        ->assertDontSee('<h2>Education</h2>', false)
        ->assertDontSee('<h2>Certifications</h2>', false)
        ->assertDontSee('<h2>Achievements</h2>', false)
        // ATS compliance: no layout tables
        ->assertDontSee('<table', false);
});

it('reflects master profile edits immediately in the live preview', function () {
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $profile = Profile::factory()->for($editor)->create([
        'full_name' => 'Initial Name',
    ]);

    $ed = Education::query()->create([
        'profile_id' => $profile->id,
        'institution' => 'Initial University',
        'qualification' => 'BSc',
        'started_on' => now()->subYears(4)->toDateString(),
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);
    $cert = Certification::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Sample Cert',
        'issuer' => 'Sample Issuer',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);
    $ach = Achievement::query()->create([
        'profile_id' => $profile->id,
        'title' => 'Sample Award',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $variant = ResumeVariant::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Live Sync Resume',
        'slug' => 'live-sync-resume',
        'visibility' => Visibility::Private->value,
        'template' => 'ats-classic',
    ]);

    foreach ([
        ['education', $ed->id],
        ['certifications', $cert->id],
        ['achievements', $ach->id],
    ] as [$section, $id]) {
        $morph = ResumeVariant::SECTION_TO_MORPH[$section];
        ResumeItem::query()->create([
            'resume_variant_id' => $variant->id,
            'itemable_type' => $morph,
            'itemable_id' => $id,
            'section' => $section,
            'sort_order' => 10,
        ]);
    }

    $profile->update(['full_name' => 'Updated Name']);
    $ed->update(['institution' => 'Updated University']);

    $this->actingAs($editor)
        ->get("/control/resume/variants/{$variant->id}/preview")
        ->assertOk()
        ->assertSee('Updated Name')
        ->assertSee('Updated University')
        ->assertSee('Sample Cert')
        ->assertSee('Sample Award')
        ->assertDontSee('Initial Name')
        ->assertDontSee('Initial University');
});

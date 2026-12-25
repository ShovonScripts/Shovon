<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Experience;
use App\Models\PageSection;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SkillEvidence;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders computed overview metrics strictly from published records', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create([
        'full_name' => 'Sample Owner',
        'headline' => 'Full-Stack Developer',
        'public_email' => 'sample@example.test',
    ]);

    $publishedExp = Experience::query()->create([
        'profile_id' => $profile->id,
        'organization' => 'Sample Public Org',
        'title' => 'Lead Developer',
        'industry' => 'EdTech',
        'started_on' => now()->subYears(3)->toDateString(),
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);
    $publishedExp->responsibilities()->create([
        'type' => 'responsibility',
        'body' => 'Built internal web platforms',
        'sort_order' => 1,
    ]);

    // Draft experience should NEVER leak into overview
    Experience::query()->create([
        'profile_id' => $profile->id,
        'organization' => 'Secret Draft Org',
        'title' => 'Secret Role',
        'industry' => 'ConfidentialIndustry',
        'started_on' => now()->subYears(10)->toDateString(),
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);

    $projectCategory = ProjectCategory::query()->create(['name' => 'Web', 'slug' => 'web']);
    $publicTool = Tool::query()->create(['name' => 'Laravel', 'slug' => 'laravel']);
    $draftTool = Tool::query()->create(['name' => 'SecretFramework', 'slug' => 'secret-framework']);

    $publicProject = Project::query()->create([
        'profile_id' => $profile->id,
        'project_category_id' => $projectCategory->id,
        'title' => 'Sample Public Project',
        'slug' => 'sample-public-project',
        'outcome_line' => 'Delivered public outcome',
        'state' => 'live',
        'permission_status' => PermissionStatus::Granted->value,
        'is_featured' => true,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);
    $publicProject->tools()->attach($publicTool->id);

    $pendingProject = Project::query()->create([
        'profile_id' => $profile->id,
        'project_category_id' => $projectCategory->id,
        'title' => 'Sample Pending Project',
        'slug' => 'sample-pending-project',
        'state' => 'live',
        'permission_status' => PermissionStatus::Pending->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);
    $pendingProject->tools()->attach($draftTool->id);

    $leadCategory = SkillCategory::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Software & Technology',
        'slug' => 'software-technology',
        'is_lead' => true,
        'visibility' => Visibility::Public->value,
    ]);

    $featuredWithEvidence = Skill::query()->create([
        'skill_category_id' => $leadCategory->id,
        'name' => 'PHP Architecture',
        'slug' => 'php-architecture',
        'is_featured' => true,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);
    SkillEvidence::query()->create([
        'skill_id' => $featuredWithEvidence->id,
        'evidenceable_type' => 'project',
        'evidenceable_id' => $publicProject->id,
        'sort_order' => 1,
    ]);

    // Featured skill WITHOUT public evidence should NOT appear on homepage competencies
    Skill::query()->create([
        'skill_category_id' => $leadCategory->id,
        'name' => 'Unproven Featured Skill',
        'slug' => 'unproven-featured-skill',
        'is_featured' => true,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('3+ years')
        ->assertSee('EdTech')
        ->assertSee('Laravel')
        ->assertSee('Built internal web platforms')
        ->assertSee('Sample Public Project')
        ->assertSee('PHP Architecture')
        ->assertSee('sample@example.test')
        ->assertDontSee('ConfidentialIndustry')
        ->assertDontSee('SecretFramework')
        ->assertDontSee('Sample Pending Project')
        ->assertDontSee('Unproven Featured Skill');
});

it('respects disabled sections and custom order from page_sections', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    Profile::factory()->for($owner)->create([
        'full_name' => 'Sample Owner',
        'public_email' => 'hidden@example.test',
    ]);

    PageSection::query()->create([
        'page' => 'home',
        'type' => 'rich_text',
        'config' => ['eyebrow' => 'Custom', 'title' => 'First Band', 'body' => 'Custom text appears first.'],
        'is_enabled' => true,
        'sort_order' => 10,
    ]);

    PageSection::query()->create([
        'page' => 'home',
        'type' => 'hero',
        'config' => [],
        'is_enabled' => true,
        'sort_order' => 20,
    ]);

    PageSection::query()->create([
        'page' => 'home',
        'type' => 'contact',
        'config' => [],
        'is_enabled' => false,
        'sort_order' => 30,
    ]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSeeInOrder(['First Band', 'Sample Owner'])
        ->assertDontSee('hidden@example.test');
});

it('passes skill acceptance examples from docs/09', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create();

    $category = SkillCategory::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Brand New Custom Category',
        'slug' => 'brand-new-custom-category',
        'visibility' => Visibility::Public->value,
    ]);

    $publicSkill = Skill::query()->create([
        'skill_category_id' => $category->id,
        'name' => 'Public Skill With Draft Project',
        'slug' => 'public-skill-with-draft-project',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $projectCategory = ProjectCategory::query()->create(['name' => 'Systems', 'slug' => 'systems']);
    $draftProject = Project::query()->create([
        'profile_id' => $profile->id,
        'project_category_id' => $projectCategory->id,
        'title' => 'Hidden Draft Project',
        'slug' => 'hidden-draft-project',
        'state' => 'building',
        'permission_status' => PermissionStatus::NotRequired->value,
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);
    SkillEvidence::query()->create([
        'skill_id' => $publicSkill->id,
        'evidenceable_type' => 'project',
        'evidenceable_id' => $draftProject->id,
        'sort_order' => 1,
    ]);

    $privateSkill = Skill::query()->create([
        'skill_category_id' => $category->id,
        'name' => 'Private Skill',
        'slug' => 'private-skill',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Private->value,
        'published_at' => now()->subDay(),
    ]);

    // Draft project is not mentioned on the public skill page
    $this->get("/expertise/{$publicSkill->slug}")
        ->assertOk()
        ->assertSee('Public Skill With Draft Project')
        ->assertDontSee('Hidden Draft Project');

    // Private skill returns 404 to guests
    $this->get("/expertise/{$privateSkill->slug}")->assertNotFound();

    // New category added in DB shows on /expertise with no code change
    $this->get('/expertise')
        ->assertOk()
        ->assertSee('Brand New Custom Category');
});

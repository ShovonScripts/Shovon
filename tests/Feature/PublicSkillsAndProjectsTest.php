<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\SkillLevel;
use App\Enums\Visibility;
use App\Models\Profile;
use App\Models\ProjectCategory;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('hides draft or permission-pending projects on public skill pages (doc 09 acceptance)', function () {
    $profile = Profile::factory()->create();
    $skillCat = $profile->skillCategories()->create(['name' => 'Software', 'slug' => 'software', 'is_lead' => true, 'visibility' => 'public']);
    $projCat = ProjectCategory::query()->create(['name' => 'Systems', 'slug' => 'systems']);

    $skill = Skill::query()->create([
        'skill_category_id' => $skillCat->id,
        'name' => 'Backend',
        'slug' => 'backend',
        'level' => SkillLevel::Intermediate->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $draftProject = $profile->projects()->create([
        'project_category_id' => $projCat->id,
        'title' => 'SECRET_DRAFT_PROJECT',
        'slug' => 'secret-draft-project',
        'permission_status' => PermissionStatus::Pending->value,
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);

    $publicProject = $profile->projects()->create([
        'project_category_id' => $projCat->id,
        'title' => 'Public Case Study',
        'slug' => 'public-case-study',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $skill->evidences()->create(['evidenceable_type' => 'project', 'evidenceable_id' => $draftProject->id]);
    $skill->evidences()->create(['evidenceable_type' => 'project', 'evidenceable_id' => $publicProject->id]);

    $this->get('/expertise/backend')
        ->assertOk()
        ->assertSee('Public Case Study')
        ->assertDontSee('SECRET_DRAFT_PROJECT')
        ->assertDontSee('data-page=');
});

it('returns 404 for private or draft skills and shows newly added public categories dynamically (doc 09 acceptance)', function () {
    $profile = Profile::factory()->create();
    $cat = $profile->skillCategories()->create(['name' => 'Dynamic Category', 'slug' => 'dynamic-category', 'visibility' => 'public']);

    Skill::query()->create([
        'skill_category_id' => $cat->id,
        'name' => 'Private Skill',
        'slug' => 'private-skill',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Private->value,
        'published_at' => now()->subMinute(),
    ]);

    Skill::query()->create([
        'skill_category_id' => $cat->id,
        'name' => 'Visible Dynamic Skill',
        'slug' => 'visible-dynamic-skill',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $this->get('/expertise/private-skill')->assertNotFound();

    $this->get('/expertise')
        ->assertOk()
        ->assertSee('Dynamic Category')
        ->assertSee('Visible Dynamic Skill')
        ->assertDontSee('Private Skill');
});

it('blocks unpublished or unpermitted projects and renders published case studies with related skills', function () {
    $profile = Profile::factory()->create();
    $skillCat = $profile->skillCategories()->create(['name' => 'Software', 'slug' => 'software', 'visibility' => 'public']);
    $projCat = ProjectCategory::query()->create(['name' => 'Web Apps', 'slug' => 'web-apps']);

    $skill = Skill::query()->create([
        'skill_category_id' => $skillCat->id,
        'name' => 'Laravel Systems',
        'slug' => 'laravel-systems',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $project = $profile->projects()->create([
        'project_category_id' => $projCat->id,
        'title' => 'Sample Public Project',
        'slug' => 'sample-public-project',
        'outcome_line' => 'Sample outcome line',
        'problem' => 'Sample problem statement',
        'approach' => 'Sample approach',
        'result' => 'Sample result',
        'live_url' => 'https://example.com/live',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $profile->projects()->create([
        'project_category_id' => $projCat->id,
        'title' => 'Pending Permission Project',
        'slug' => 'pending-permission-project',
        'permission_status' => PermissionStatus::Pending->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $skill->evidences()->create(['evidenceable_type' => 'project', 'evidenceable_id' => $project->id]);

    $this->get('/projects/pending-permission-project')->assertNotFound();

    $this->get('/projects')
        ->assertOk()
        ->assertSee('Sample Public Project')
        ->assertDontSee('Pending Permission Project');

    $this->get('/projects/sample-public-project')
        ->assertOk()
        ->assertSee('Sample problem statement')
        ->assertSee('Sample approach')
        ->assertSee('Sample result')
        ->assertSee('Laravel Systems')
        ->assertSee('rel="noopener noreferrer"', false);
});

it('serves unlisted items directly with noindex and hides them from listings', function () {
    $profile = Profile::factory()->create();
    $projCat = ProjectCategory::query()->create(['name' => 'Internal', 'slug' => 'internal']);

    $profile->projects()->create([
        'project_category_id' => $projCat->id,
        'title' => 'Unlisted Case Study',
        'slug' => 'unlisted-case-study',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Unlisted->value,
        'published_at' => now()->subMinute(),
    ]);

    $this->get('/projects')->assertOk()->assertDontSee('Unlisted Case Study');
    $this->get('/projects/unlisted-case-study')
        ->assertOk()
        ->assertSee('noindex, nofollow')
        ->assertSee('Unlisted Case Study');
});

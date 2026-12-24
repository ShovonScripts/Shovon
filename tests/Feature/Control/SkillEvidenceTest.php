<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Profile;
use App\Models\ProjectCategory;
use App\Models\Skill;
use App\Models\SkillEvidence;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('links polymorphic evidence using morph aliases and prevents duplicates', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create();
    $skillCat = $profile->skillCategories()->create(['name' => 'Dev', 'slug' => 'dev', 'visibility' => 'public']);
    $projCat = ProjectCategory::query()->create(['name' => 'Web', 'slug' => 'web']);

    $skill = Skill::query()->create([
        'skill_category_id' => $skillCat->id,
        'name' => 'Full-Stack Web',
        'slug' => 'full-stack-web',
        'is_featured' => true,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $project = $profile->projects()->create([
        'project_category_id' => $projCat->id,
        'title' => 'Sample Project A',
        'slug' => 'sample-project-a',
        'permission_status' => PermissionStatus::Pending->value,
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);

    $this->actingAs($owner)
        ->post("/control/capabilities/skills/{$skill->id}/evidences", [
            'evidenceable_type' => 'project',
            'evidenceable_id' => $project->id,
            'note' => 'Built end-to-end',
        ])
        ->assertSessionHasNoErrors();

    $evidence = SkillEvidence::query()->firstOrFail();
    expect($evidence->evidenceable_type)->toBe('project')
        ->and($evidence->evidenceable_id)->toBe($project->id);

    // Duplicate blocked.
    $this->actingAs($owner)
        ->post("/control/capabilities/skills/{$skill->id}/evidences", [
            'evidenceable_type' => 'project',
            'evidenceable_id' => $project->id,
        ])
        ->assertSessionHasErrors('evidenceable_id');
});

it('flags featured public skills without public evidence and updates dashboard count', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create();
    $skillCat = $profile->skillCategories()->create(['name' => 'Dev', 'slug' => 'dev', 'visibility' => 'public']);
    $projCat = ProjectCategory::query()->create(['name' => 'Web', 'slug' => 'web']);

    $skill = Skill::query()->create([
        'skill_category_id' => $skillCat->id,
        'name' => 'Backend',
        'slug' => 'backend',
        'is_featured' => true,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $draftProject = $profile->projects()->create([
        'project_category_id' => $projCat->id,
        'title' => 'Draft Project',
        'slug' => 'draft-project',
        'permission_status' => PermissionStatus::Pending->value,
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);

    $skill->evidences()->create([
        'evidenceable_type' => 'project',
        'evidenceable_id' => $draftProject->id,
    ]);

    // Still missing PUBLIC evidence.
    $this->actingAs($owner)
        ->get('/control')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->where('stats.featured_skills_without_evidence', 1));

    $this->actingAs($owner)
        ->get('/control/capabilities/skills')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->where('skills.0.missing_evidence_warning', true));

    // Once project is granted & published, warning clears.
    $draftProject->update([
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $this->actingAs($owner)
        ->get('/control')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->where('stats.featured_skills_without_evidence', 0));
});

it('removes evidence rows when the target is deleted and guards unlink permissions', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $profile = Profile::factory()->for($owner)->create();
    $skillCat = $profile->skillCategories()->create(['name' => 'Dev', 'slug' => 'dev', 'visibility' => 'public']);

    $skill = Skill::query()->create([
        'skill_category_id' => $skillCat->id,
        'name' => 'API Design',
        'slug' => 'api-design',
    ]);

    $exp = $profile->experiences()->create([
        'organization' => 'Sample Org',
        'title' => 'Sample Role',
        'started_on' => '2024-01-01',
    ]);

    $this->actingAs($editor)
        ->post("/control/capabilities/skills/{$skill->id}/evidences", [
            'evidenceable_type' => 'experience',
            'evidenceable_id' => $exp->id,
        ])
        ->assertSessionHasNoErrors();

    $evidence = SkillEvidence::query()->firstOrFail();

    $this->actingAs($editor)
        ->delete("/control/capabilities/skills/{$skill->id}/evidences/{$evidence->id}")
        ->assertForbidden();

    // Deleting target cleans up evidence automatically.
    $exp->delete();
    expect(SkillEvidence::query()->count())->toBe(0);
});

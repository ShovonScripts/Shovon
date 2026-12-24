<?php

use App\Enums\PublishStatus;
use App\Enums\SkillLevel;
use App\Enums\Visibility;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\Tool;
use App\Models\User;
use Database\Seeders\SkillTaxonomySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests from capabilities routes', function () {
    $this->get('/control/capabilities/categories')->assertRedirect('/login');
    $this->get('/control/capabilities/skills')->assertRedirect('/login');
    $this->get('/control/capabilities/tools')->assertRedirect('/login');
});

it('seeds the starting taxonomy idempotently as draft and private with null levels', function () {
    Profile::factory()->create();

    $this->seed(SkillTaxonomySeeder::class);
    $this->seed(SkillTaxonomySeeder::class);

    expect(SkillCategory::query()->count())->toBe(5)
        ->and(SkillCategory::query()->where('is_lead', true)->value('name'))->toBe('Software & Technology')
        ->and(Skill::query()->count())->toBe(34)
        ->and(Skill::query()->whereNotNull('level')->exists())->toBeFalse()
        ->and(Skill::query()->where('status', '!=', PublishStatus::Draft->value)->exists())->toBeFalse()
        ->and(Skill::query()->where('visibility', '!=', Visibility::Private->value)->exists())->toBeFalse();
});

it('allows owners to CRUD categories, tools, and skills with tool syncing and restricts deleting categories in use', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    Profile::factory()->for($owner)->create();

    $this->actingAs($owner)
        ->post('/control/capabilities/categories', [
            'name' => 'Sample Category',
            'is_lead' => true,
            'visibility' => 'public',
        ])
        ->assertSessionHasNoErrors();

    $category = SkillCategory::query()->firstOrFail();

    $this->actingAs($owner)
        ->post('/control/capabilities/tools', [
            'name' => 'Sample Tool',
            'url' => 'https://example.com',
        ])
        ->assertSessionHasNoErrors();

    $tool = Tool::query()->firstOrFail();

    $this->actingAs($owner)
        ->post('/control/capabilities/skills', [
            'skill_category_id' => $category->id,
            'name' => 'Sample Skill',
            'level' => SkillLevel::Intermediate->value,
            'started_on' => '2024-01-01',
            'is_featured' => true,
            'status' => 'published',
            'visibility' => 'public',
            'tool_ids' => [$tool->id],
        ])
        ->assertSessionHasNoErrors();

    $skill = Skill::query()->with('tools')->firstOrFail();

    expect($skill->level)->toBe(SkillLevel::Intermediate)
        ->and($skill->tools->pluck('id')->all())->toBe([$tool->id]);

    // Category in use cannot be deleted.
    $this->actingAs($owner)
        ->delete("/control/capabilities/categories/{$category->id}")
        ->assertSessionHasErrors('category');

    // Delete skill (soft delete still blocks deleting category because of FK restrict).
    $this->actingAs($owner)->delete("/control/capabilities/skills/{$skill->id}")->assertRedirect();
    $this->actingAs($owner)->delete("/control/capabilities/categories/{$category->id}")->assertSessionHasErrors('category');
});

it('allows editors to create draft skills but forbids publishing or deleting', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $profile = Profile::factory()->for($owner)->create();

    $category = $profile->skillCategories()->create([
        'name' => 'Sample Cat',
        'slug' => 'sample-cat',
        'visibility' => 'private',
    ]);

    $this->actingAs($editor)
        ->post('/control/capabilities/skills', [
            'skill_category_id' => $category->id,
            'name' => 'Draft Skill',
            'status' => 'draft',
            'visibility' => 'private',
        ])
        ->assertSessionHasNoErrors();

    $skill = Skill::query()->firstOrFail();

    $this->actingAs($editor)
        ->post('/control/capabilities/skills', [
            'skill_category_id' => $category->id,
            'name' => 'Unauthorized Publish',
            'status' => 'published',
            'visibility' => 'public',
        ])
        ->assertForbidden();

    $this->actingAs($editor)->delete("/control/capabilities/skills/{$skill->id}")->assertForbidden();
    $this->actingAs($editor)->delete("/control/capabilities/categories/{$category->id}")->assertForbidden();
});

<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('redirects guests from project routes', function () {
    $this->get('/control/work/project-categories')->assertRedirect('/login');
    $this->get('/control/work/projects')->assertRedirect('/login');
});

it('blocks publishing projects while permission is pending or denied', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    Profile::factory()->for($owner)->create();
    $category = ProjectCategory::query()->create(['name' => 'Web Systems', 'slug' => 'web-systems']);

    $this->actingAs($owner)
        ->post('/control/work/projects', [
            'project_category_id' => $category->id,
            'title' => 'Sample Pending Project',
            'state' => 'live',
            'permission_status' => PermissionStatus::Pending->value,
            'status' => PublishStatus::Published->value,
            'visibility' => 'public',
        ])
        ->assertSessionHasErrors('status');

    $this->actingAs($owner)
        ->post('/control/work/projects', [
            'project_category_id' => $category->id,
            'title' => 'Sample Denied Project',
            'state' => 'live',
            'permission_status' => PermissionStatus::Denied->value,
            'status' => PublishStatus::Published->value,
            'visibility' => 'public',
        ])
        ->assertSessionHasErrors('status');

    expect(Project::query()->count())->toBe(0);

    $this->actingAs($owner)
        ->post('/control/work/projects', [
            'project_category_id' => $category->id,
            'title' => 'Sample Granted Project',
            'state' => 'live',
            'permission_status' => PermissionStatus::Granted->value,
            'status' => PublishStatus::Published->value,
            'visibility' => 'public',
        ])
        ->assertSessionHasNoErrors();

    expect(Project::query()->published()->count())->toBe(1);
});

it('excludes pending and denied projects from published() scope even if forced in DB', function () {
    $profile = Profile::factory()->create();
    $category = ProjectCategory::query()->create(['name' => 'Apps', 'slug' => 'apps']);

    $granted = $profile->projects()->create([
        'project_category_id' => $category->id,
        'title' => 'Granted',
        'slug' => 'granted',
        'permission_status' => 'granted',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->subMinute(),
    ]);

    $profile->projects()->create([
        'project_category_id' => $category->id,
        'title' => 'Forced Pending',
        'slug' => 'forced-pending',
        'permission_status' => 'pending',
        'status' => 'published',
        'visibility' => 'public',
        'published_at' => now()->subMinute(),
    ]);

    expect(Project::query()->published()->pluck('id')->all())->toBe([$granted->id]);
});

it('supports gallery image uploads, rejects SVG, and guards deletes', function () {
    Storage::fake('public');
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $profile = Profile::factory()->for($owner)->create();
    $category = ProjectCategory::query()->create(['name' => 'Systems', 'slug' => 'systems']);

    $project = $profile->projects()->create([
        'project_category_id' => $category->id,
        'title' => 'Sample Project A',
        'slug' => 'sample-project-a',
        'permission_status' => 'not_required',
        'status' => 'draft',
        'visibility' => 'private',
    ]);

    $svg = UploadedFile::fake()->createWithContent('bad.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
    $this->actingAs($owner)
        ->post("/control/work/projects/{$project->id}/gallery", [
            'image' => $svg,
            'alt' => 'Bad SVG',
        ])
        ->assertSessionHasErrors('image');

    $this->actingAs($editor)
        ->post("/control/work/projects/{$project->id}/gallery", [
            'image' => UploadedFile::fake()->image('screen.png', 800, 600),
            'alt' => 'Sample screenshot',
        ])
        ->assertSessionHasNoErrors();

    $media = $project->getFirstMedia('gallery');
    expect($media)->not->toBeNull()
        ->and($media->getCustomProperty('alt'))->toBe('Sample screenshot');

    $this->actingAs($editor)
        ->delete("/control/work/projects/{$project->id}/gallery/{$media->id}")
        ->assertForbidden();

    $this->actingAs($owner)
        ->delete("/control/work/projects/{$project->id}/gallery/{$media->id}")
        ->assertRedirect();

    expect($project->fresh()->getMedia('gallery'))->toHaveCount(0);
});

it('blocks deleting a project category that still has projects', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create();
    $category = ProjectCategory::query()->create(['name' => 'Used', 'slug' => 'used']);

    $profile->projects()->create([
        'project_category_id' => $category->id,
        'title' => 'Linked Project',
        'slug' => 'linked-project',
    ]);

    $this->actingAs($owner)
        ->delete("/control/work/project-categories/{$category->id}")
        ->assertSessionHasErrors('category');
});

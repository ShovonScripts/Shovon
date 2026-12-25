<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('restricts data export routes to the owner', function () {
    $editor = User::factory()->withTwoFactor()->editor()->create();

    $this->get('/control/system/export')->assertRedirect('/login');
    $this->actingAs($editor)->get('/control/system/export')->assertForbidden();
    $this->actingAs($editor)->get('/control/system/export/json')->assertForbidden();
    $this->actingAs($editor)->get('/control/system/export/csv?dataset=projects')->assertForbidden();
});

it('exports profile data as JSON and CSV for the owner', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create(['full_name' => 'Sample Export Owner']);

    $category = ProjectCategory::query()->create(['name' => 'Systems', 'slug' => 'systems']);
    Project::query()->create([
        'profile_id' => $profile->id,
        'project_category_id' => $category->id,
        'title' => 'Sample Export Project',
        'slug' => 'sample-export-project',
        'state' => 'live',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $jsonResponse = $this->actingAs($owner)->get('/control/system/export/json');
    $jsonResponse->assertOk()
        ->assertHeader('content-type', 'application/json; charset=UTF-8');

    expect($jsonResponse->streamedContent())
        ->toContain('Sample Export Owner')
        ->toContain('Sample Export Project');

    $csvResponse = $this->actingAs($owner)->get('/control/system/export/csv?dataset=projects');
    $csvResponse->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    expect($csvResponse->streamedContent())
        ->toContain('Title')
        ->toContain('Sample Export Project');
});

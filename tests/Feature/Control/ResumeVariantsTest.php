<?php

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\ResumeItem;
use App\Models\ResumeVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('redirects guests from resume variant routes', function () {
    $this->get('/control/resume/variants')->assertRedirect('/login');
});

it('allows owner to create, update, duplicate, and delete resume variants', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create();

    $exp = Experience::query()->create([
        'profile_id' => $profile->id,
        'organization' => 'Sample Org',
        'title' => 'Developer',
        'started_on' => now()->subYear()->toDateString(),
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $this->actingAs($owner)
        ->post('/control/resume/variants', [
            'name' => 'Full-Stack Developer',
            'headline' => 'Full-Stack Web Developer',
            'summary' => 'Builds web systems.',
            'visibility' => 'public',
            'template' => 'ats-classic',
        ])
        ->assertRedirect();

    $variant = ResumeVariant::query()->firstOrFail();
    expect($variant->slug)->toBe('full-stack-developer');

    $this->actingAs($owner)
        ->post("/control/resume/variants/{$variant->id}/items", [
            'section' => 'experience',
            'itemable_id' => $exp->id,
            'override_text' => 'Custom bullet summary.',
        ])
        ->assertRedirect();

    // Duplicate item is blocked
    $this->actingAs($owner)
        ->post("/control/resume/variants/{$variant->id}/items", [
            'section' => 'experience',
            'itemable_id' => $exp->id,
        ])
        ->assertSessionHasErrors('itemable_id');

    $this->actingAs($owner)
        ->post("/control/resume/variants/{$variant->id}/duplicate")
        ->assertRedirect();

    $copy = ResumeVariant::query()->where('id', '!=', $variant->id)->firstOrFail();
    expect($copy->items()->count())->toBe(1);
    expect($copy->visibility)->toBe(Visibility::Private);

    $this->actingAs($owner)
        ->delete("/control/resume/variants/{$copy->id}")
        ->assertRedirect();

    expect(ResumeVariant::query()->whereKey($copy->id)->exists())->toBeFalse();
});

it('flags non-public items attached to a public variant', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create();

    $draftExp = Experience::query()->create([
        'profile_id' => $profile->id,
        'organization' => 'Draft Org',
        'title' => 'Draft Role',
        'started_on' => now()->subYear()->toDateString(),
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);

    $variant = ResumeVariant::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Public Resume',
        'slug' => 'public-resume',
        'visibility' => Visibility::Public->value,
        'template' => 'ats-classic',
    ]);

    ResumeItem::query()->create([
        'resume_variant_id' => $variant->id,
        'itemable_type' => 'experience',
        'itemable_id' => $draftExp->id,
        'section' => 'experience',
        'sort_order' => 10,
    ]);

    $this->actingAs($owner)
        ->get("/control/resume/variants/{$variant->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('control/resume/VariantEdit')
            ->where('nonPublicWarnings', 1)
        );
});

it('enforces editor permissions on resume variants and items', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $profile = Profile::factory()->for($owner)->create();

    $expA = Experience::query()->create([
        'profile_id' => $profile->id,
        'organization' => 'Org A',
        'title' => 'Role A',
        'started_on' => now()->subYears(2)->toDateString(),
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);
    $expB = Experience::query()->create([
        'profile_id' => $profile->id,
        'organization' => 'Org B',
        'title' => 'Role B',
        'started_on' => now()->subYear()->toDateString(),
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $variant = ResumeVariant::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Systems Resume',
        'slug' => 'systems-resume',
        'visibility' => Visibility::Private->value,
        'template' => 'ats-classic',
    ]);

    $this->actingAs($editor)
        ->post("/control/resume/variants/{$variant->id}/items", [
            'section' => 'experience',
            'itemable_id' => $expA->id,
        ])
        ->assertRedirect();

    $this->actingAs($editor)
        ->post("/control/resume/variants/{$variant->id}/items", [
            'section' => 'experience',
            'itemable_id' => $expB->id,
        ])
        ->assertRedirect();

    $itemA = ResumeItem::query()->where('itemable_id', $expA->id)->firstOrFail();
    $itemB = ResumeItem::query()->where('itemable_id', $expB->id)->firstOrFail();

    $this->actingAs($editor)
        ->post("/control/resume/variants/{$variant->id}/items/reorder", [
            'section' => 'experience',
            'ids' => [$itemB->id, $itemA->id],
        ])
        ->assertRedirect();

    expect($itemB->fresh()->sort_order)->toBeLessThan($itemA->fresh()->sort_order);

    $this->actingAs($editor)
        ->delete("/control/resume/variants/{$variant->id}")
        ->assertForbidden();

    $this->actingAs($editor)
        ->delete("/control/resume/variants/{$variant->id}/items/{$itemA->id}")
        ->assertForbidden();
});

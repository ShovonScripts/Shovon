<?php

use App\Models\PageSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('redirects guests from homepage sections routes', function () {
    $this->get('/control/site/homepage-sections')->assertRedirect('/login');
    $this->post('/control/site/homepage-sections/initialize')->assertRedirect('/login');
});

it('initializes default homepage sections for owner', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();

    $this->actingAs($owner)
        ->post('/control/site/homepage-sections/initialize')
        ->assertRedirect();

    expect(PageSection::query()->where('page', 'home')->count())->toBe(8);
    expect(PageSection::query()->where('page', 'home')->orderBy('sort_order')->pluck('type')->all())
        ->toBe([
            'hero',
            'overview',
            'featured_projects',
            'competencies',
            'experience',
            'achievements',
            'insights',
            'contact',
        ]);

    $this->actingAs($owner)
        ->get('/control/site/homepage-sections')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('control/site/HomepageSections')
            ->has('items', 8)
            ->has('catalog', 9)
        );
});

it('allows owner and editor to add, configure, toggle, and reorder sections', function () {
    $editor = User::factory()->withTwoFactor()->editor()->create();

    $this->actingAs($editor)
        ->post('/control/site/homepage-sections', [
            'type' => 'rich_text',
            'is_enabled' => true,
            'config' => [
                'eyebrow' => 'Note',
                'title' => 'Sample Note Heading',
                'body' => 'Sample editorial note body.',
            ],
        ])
        ->assertRedirect();

    $first = PageSection::query()->firstOrFail();

    $this->actingAs($editor)
        ->post('/control/site/homepage-sections', [
            'type' => 'overview',
            'is_enabled' => true,
            'config' => [
                'title' => 'Updated Overview',
            ],
        ])
        ->assertRedirect();

    $second = PageSection::query()->where('id', '!=', $first->id)->firstOrFail();

    $this->actingAs($editor)
        ->put("/control/site/homepage-sections/{$first->id}", [
            'is_enabled' => false,
            'config' => ['title' => 'Renamed Note'],
        ])
        ->assertRedirect();

    expect($first->fresh()->is_enabled)->toBeFalse();
    expect($first->fresh()->config['title'])->toBe('Renamed Note');

    $this->actingAs($editor)
        ->post('/control/site/homepage-sections/reorder', [
            'ids' => [$second->id, $first->id],
        ])
        ->assertRedirect();

    expect($second->fresh()->sort_order)->toBeLessThan($first->fresh()->sort_order);
});

it('validates section type and config rules', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();

    $this->actingAs($owner)
        ->post('/control/site/homepage-sections', [
            'type' => 'non_existent_section',
        ])
        ->assertSessionHasErrors('type');

    $this->actingAs($owner)
        ->post('/control/site/homepage-sections', [
            'type' => 'featured_projects',
            'config' => ['limit' => 999],
        ])
        ->assertSessionHasErrors('config.limit');
});

it('forbids editor from deleting homepage sections and allows owner', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();

    $section = PageSection::query()->create([
        'page' => 'home',
        'type' => 'rich_text',
        'config' => ['title' => 'Temporary note'],
        'is_enabled' => true,
        'sort_order' => 10,
    ]);

    $this->actingAs($editor)
        ->delete("/control/site/homepage-sections/{$section->id}")
        ->assertForbidden();

    expect(PageSection::query()->whereKey($section->id)->exists())->toBeTrue();

    $this->actingAs($owner)
        ->delete("/control/site/homepage-sections/{$section->id}")
        ->assertRedirect();

    expect(PageSection::query()->whereKey($section->id)->exists())->toBeFalse();
});

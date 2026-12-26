<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Redirect;
use App\Models\SeoMeta;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('generates sitemap.xml containing only published public URLs', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create(['public_email' => 'sample@example.test']);

    $projectCategory = ProjectCategory::query()->create(['name' => 'Web', 'slug' => 'web']);
    Project::query()->create([
        'profile_id' => $profile->id,
        'project_category_id' => $projectCategory->id,
        'title' => 'Public Case Study',
        'slug' => 'public-case-study',
        'state' => 'live',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);
    Project::query()->create([
        'profile_id' => $profile->id,
        'project_category_id' => $projectCategory->id,
        'title' => 'Unlisted Case Study',
        'slug' => 'unlisted-case-study',
        'state' => 'live',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Unlisted->value,
        'published_at' => now()->subDay(),
    ]);
    Project::query()->create([
        'profile_id' => $profile->id,
        'project_category_id' => $projectCategory->id,
        'title' => 'Draft Case Study',
        'slug' => 'draft-case-study',
        'state' => 'live',
        'permission_status' => PermissionStatus::NotRequired->value,
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);

    $skillCategory = SkillCategory::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Software',
        'slug' => 'software',
        'visibility' => Visibility::Public->value,
    ]);
    Skill::query()->create([
        'skill_category_id' => $skillCategory->id,
        'name' => 'Public Skill',
        'slug' => 'public-skill',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);
    Skill::query()->create([
        'skill_category_id' => $skillCategory->id,
        'name' => 'Private Skill',
        'slug' => 'private-skill',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Private->value,
        'published_at' => now()->subDay(),
    ]);

    SiteSetting::setValue('now_page', [
        'title' => 'Now',
        'body_markdown' => 'Building things.',
        'is_published' => true,
        'updated_at' => now()->toAtomString(),
    ]);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('content-type', 'application/xml; charset=UTF-8')
        ->assertSee('/about')
        ->assertSee('/projects/public-case-study')
        ->assertSee('/expertise/public-skill')
        ->assertSee('/now')
        ->assertSee('/contact')
        ->assertDontSee('/projects/unlisted-case-study')
        ->assertDontSee('/projects/draft-case-study')
        ->assertDontSee('/expertise/private-skill');
});

it('serves robots.txt disallowing /control and includes sitemap URL', function () {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('content-type', 'text/plain; charset=UTF-8')
        ->assertSee('Disallow: /control')
        ->assertSee('Sitemap:')
        ->assertSee('/sitemap.xml');
});

it('applies 301 and 302 redirects on public paths', function () {
    Redirect::query()->create([
        'from_path' => '/old-work',
        'to_path' => '/projects',
        'code' => 301,
    ]);

    $this->get('/old-work')
        ->assertRedirect('/projects')
        ->assertStatus(301);
});

it('renders Open Graph and canonical tags on public pages', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('rel="canonical"', false)
        ->assertSee('property="og:title"', false)
        ->assertSee('property="og:description"', false)
        ->assertSee('property="og:url"', false);
});

it('allows owner and editor to manage SEO overrides and redirects, with owner-only delete', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();

    $this->get('/control/site/seo')->assertRedirect('/login');

    $this->actingAs($editor)
        ->get('/control/site/seo')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('control/site/Seo')
            ->has('pages', 7)
        );

    $this->actingAs($editor)
        ->post('/control/site/seo/pages', [
            'page_key' => 'home',
            'title' => 'Custom Home Title',
            'description' => 'Custom home description.',
            'noindex' => false,
        ])
        ->assertRedirect();

    expect(SeoMeta::query()->where('page_key', 'home')->value('title'))->toBe('Custom Home Title');

    $this->actingAs($editor)
        ->post('/control/site/seo/redirects', [
            'from_path' => 'legacy-page/',
            'to_path' => '/about',
            'code' => 301,
        ])
        ->assertRedirect();

    $redirect = Redirect::query()->firstOrFail();
    expect($redirect->from_path)->toBe('/legacy-page');

    // Editor cannot delete redirects
    $this->actingAs($editor)
        ->delete("/control/site/seo/redirects/{$redirect->id}")
        ->assertForbidden();

    // Owner can delete redirects
    $this->actingAs($owner)
        ->delete("/control/site/seo/redirects/{$redirect->id}")
        ->assertRedirect();

    expect(Redirect::query()->whereKey($redirect->id)->exists())->toBeFalse();
});

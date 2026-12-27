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

it('renders Open Graph, Twitter Card, robots, canonical, and JSON-LD tags on public pages', function () {
    $owner = User::factory()->owner()->create();
    Profile::factory()->for($owner)->create([
        'full_name' => 'Sample Owner',
        'headline' => 'Full-Stack Developer',
        'short_bio' => 'Builds reliable web systems.',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('rel="canonical"', false)
        ->assertSee('name="robots" content="index, follow, max-image-preview:large', false)
        ->assertSee('property="og:site_name"', false)
        ->assertSee('property="og:title"', false)
        ->assertSee('property="og:description"', false)
        ->assertSee('property="og:url"', false)
        ->assertSee('name="twitter:card"', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('"@type":"Person"', false)
        ->assertSee('"@type":"WebSite"', false);

    $this->get('/about')
        ->assertOk()
        ->assertSee('property="og:type" content="profile"', false)
        ->assertSee('"@type":"ProfilePage"', false)
        ->assertSee('"@type":"BreadcrumbList"', false);
});

it('applies seo_metas overrides and excludes noindexed pages from sitemap and structured data', function () {
    $owner = User::factory()->owner()->create();
    Profile::factory()->for($owner)->create(['public_email' => 'sample@example.test']);

    SeoMeta::query()->create([
        'page_key' => 'home',
        'title' => 'Verified SEO Title Override',
        'description' => 'Verified SEO description override.',
        'canonical_url' => 'https://example.test/custom-home',
        'noindex' => false,
    ]);

    SeoMeta::query()->create([
        'page_key' => 'about',
        'title' => 'Hidden About Title',
        'description' => 'Hidden description',
        'noindex' => true,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('<title>Verified SEO Title Override</title>', false)
        ->assertSee('name="description" content="Verified SEO description override."', false)
        ->assertSee('rel="canonical" href="https://example.test/custom-home"', false)
        ->assertSee('application/ld+json', false);

    $this->get('/about')
        ->assertOk()
        ->assertSee('<title>Hidden About Title</title>', false)
        ->assertSee('name="robots" content="noindex, nofollow"', false)
        ->assertDontSee('application/ld+json', false);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee('/contact')
        ->assertDontSee('/about');
});

it('renders CreativeWork and BreadcrumbList JSON-LD on published project case studies', function () {
    $owner = User::factory()->owner()->create();
    $profile = Profile::factory()->for($owner)->create();
    $category = ProjectCategory::query()->create(['name' => 'Web', 'slug' => 'web']);

    Project::query()->create([
        'profile_id' => $profile->id,
        'project_category_id' => $category->id,
        'title' => 'Sample Case Study',
        'slug' => 'sample-case-study',
        'outcome_line' => 'Delivered measurable performance gains.',
        'state' => 'live',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $this->get('/projects/sample-case-study')
        ->assertOk()
        ->assertSee('"@type":"CreativeWork"', false)
        ->assertSee('"@type":"BreadcrumbList"', false)
        ->assertSee('Sample Case Study', false);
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
            ->has('pages', 10)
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

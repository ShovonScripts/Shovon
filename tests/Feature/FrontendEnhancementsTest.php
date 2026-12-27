<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\CreativeCategory;
use App\Models\CreativeWork;
use App\Models\NavigationItem;
use App\Models\Profile;
use App\Models\ProjectCategory;
use App\Models\ResumeVariant;
use App\Models\ResumeVersion;
use App\Models\Skill;
use App\Models\SkillEvidence;
use App\Models\User;
use App\ViewModels\PublicNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('renders branded 404 page without raw hex codes in public/error views or app.css', function () {
    $this->get('/non-existent-public-page-xyz')
        ->assertNotFound()
        ->assertSee('Error 404')
        ->assertSee('Page not found')
        ->assertSee('Return home');

    $files = collect([
        ...File::allFiles(resource_path('views/public')),
        ...File::allFiles(resource_path('views/components/public')),
        ...File::allFiles(resource_path('views/errors')),
    ]);

    foreach ($files as $file) {
        $contents = File::get($file->getPathname());
        expect(preg_match('/#[0-9a-fA-F]{3,8}\b/', $contents))->toBe(
            0,
            "Found raw hex colour in {$file->getRelativePathname()}"
        );
    }

    $appCss = File::get(resource_path('css/app.css'));
    expect(preg_match('/#[0-9a-fA-F]{3,8}\b/', $appCss))->toBe(0);
});

it('renders custom header and footer NavigationItem entries on public pages', function () {
    Profile::factory()->create(['full_name' => 'Sample Owner']);

    NavigationItem::query()->create([
        'location' => 'header',
        'label' => 'ProDo Agency',
        'url' => 'https://prodo.top',
        'is_enabled' => true,
        'sort_order' => 10,
    ]);

    NavigationItem::query()->create([
        'location' => 'header',
        'label' => 'Hidden Header Link',
        'url' => 'https://hidden.example.test',
        'is_enabled' => false,
        'sort_order' => 20,
    ]);

    NavigationItem::query()->create([
        'location' => 'footer',
        'label' => 'GitHub Mirror',
        'url' => 'https://github.com/example',
        'is_enabled' => true,
        'sort_order' => 10,
    ]);

    $headerLabels = collect(PublicNavigation::items())->pluck('label')->all();
    $footerLabels = collect(PublicNavigation::footerItems())->pluck('label')->all();

    expect($headerLabels)->toContain('About', 'ProDo Agency')
        ->not->toContain('Hidden Header Link')
        ->and($footerLabels)->toBe(['GitHub Mirror']);

    $this->get('/')
        ->assertOk()
        ->assertSee('ProDo Agency')
        ->assertSee('GitHub Mirror')
        ->assertDontSee('Hidden Header Link');
});

it('shows View Resume CTA in hero and linked case studies on experience timeline', function () {
    Storage::fake('local');
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create(['full_name' => 'Sample Owner']);

    $variant = ResumeVariant::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Full-Stack Developer',
        'slug' => 'full-stack-developer',
        'visibility' => Visibility::Public->value,
        'template' => 'ats-classic',
    ]);

    ResumeVersion::query()->create([
        'resume_variant_id' => $variant->id,
        'version' => '1.0',
        'snapshot' => ['header' => ['full_name' => 'Sample Owner']],
        'pdf_status' => 'ready',
        'pdf_path' => 'resumes/test.pdf',
        'is_public' => true,
        'created_by' => $owner->id,
    ]);

    $exp = $profile->experiences()->create([
        'organization' => 'Sample Org',
        'title' => 'Lead Engineer',
        'started_on' => '2023-01-01',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);
    $exp->responsibilities()->create(['type' => 'responsibility', 'body' => 'Architected APIs', 'sort_order' => 0]);
    $exp->responsibilities()->create(['type' => 'outcome', 'body' => 'Cut latency by 40%', 'sort_order' => 1]);

    $projCat = ProjectCategory::query()->create(['name' => 'Systems', 'slug' => 'systems']);
    $profile->projects()->create([
        'project_category_id' => $projCat->id,
        'experience_id' => $exp->id,
        'title' => 'Linked Public Case Study',
        'slug' => 'linked-public-case-study',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);
    $profile->projects()->create([
        'project_category_id' => $projCat->id,
        'experience_id' => $exp->id,
        'title' => 'Hidden Pending Case Study',
        'slug' => 'hidden-pending-case-study',
        'permission_status' => PermissionStatus::Pending->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('View Resume');

    $this->get('/experience')
        ->assertOk()
        ->assertSee('Responsibilities')
        ->assertSee('Verified outcomes')
        ->assertSee('Architected APIs')
        ->assertSee('Cut latency by 40%')
        ->assertSee('Linked case studies')
        ->assertSee('Linked Public Case Study')
        ->assertDontSee('Hidden Pending Case Study');
});

it('supports creative gallery uploads with WebP conversions and linking creative/article evidence to skills', function () {
    Storage::fake('public');
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $profile = Profile::factory()->for($owner)->create();

    $creativeCat = CreativeCategory::query()->create(['name' => 'Brand', 'slug' => 'brand']);
    $work = CreativeWork::query()->create([
        'creative_category_id' => $creativeCat->id,
        'title' => 'Sample Visual System',
        'slug' => 'sample-visual-system',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $this->actingAs($editor)
        ->post("/control/content/creative/{$work->id}/gallery", [
            'image' => UploadedFile::fake()->image('brand-shot.png', 900, 600),
            'alt' => 'Sample visual screenshot',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $media = $work->fresh()->getFirstMedia('gallery');
    expect($media)->not->toBeNull()
        ->and($media->hasGeneratedConversion('webp'))->toBeTrue();

    $this->actingAs($editor)
        ->delete("/control/content/creative/{$work->id}/gallery/{$media->id}")
        ->assertForbidden();

    // Link both CreativeWork and Article as skill evidence
    $articleCat = ArticleCategory::query()->create(['name' => 'Architecture', 'slug' => 'architecture']);
    $article = Article::query()->create([
        'article_category_id' => $articleCat->id,
        'type' => 'article',
        'title' => 'Modular Monoliths in Laravel',
        'slug' => 'modular-monoliths-in-laravel',
        'body_markdown' => 'Deep dive content.',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $skillCat = $profile->skillCategories()->create(['name' => 'Design & Systems', 'slug' => 'design-systems', 'visibility' => 'public']);
    $skill = Skill::query()->create([
        'skill_category_id' => $skillCat->id,
        'name' => 'Visual Systems',
        'slug' => 'visual-systems',
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $this->actingAs($owner)
        ->post("/control/capabilities/skills/{$skill->id}/evidences", [
            'evidenceable_type' => 'creative_work',
            'evidenceable_id' => $work->id,
            'note' => 'Brand system proof',
        ])
        ->assertSessionHasNoErrors();

    $this->actingAs($owner)
        ->post("/control/capabilities/skills/{$skill->id}/evidences", [
            'evidenceable_type' => 'article',
            'evidenceable_id' => $article->id,
            'note' => 'Written specification',
        ])
        ->assertSessionHasNoErrors();

    expect(SkillEvidence::query()->count())->toBe(2);

    $this->get("/expertise/{$skill->slug}")
        ->assertOk()
        ->assertSee('Sample Visual System')
        ->assertSee('Modular Monoliths in Laravel');

    $this->get('/creative')
        ->assertOk()
        ->assertSee('Sample visual screenshot')
        ->assertSee('role="dialog"', false);

    $this->actingAs($owner)
        ->delete("/control/content/creative/{$work->id}/gallery/{$media->id}")
        ->assertRedirect();

    expect($work->fresh()->getMedia('gallery'))->toHaveCount(0);
});

it('paginates public insights, exposes type filters, and serves daily analytics trends and rich previews', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create();
    $cat = ArticleCategory::query()->create(['name' => 'Notes', 'slug' => 'notes']);

    for ($i = 1; $i <= 14; $i++) {
        Article::query()->create([
            'article_category_id' => $cat->id,
            'type' => $i === 1 ? 'research' : 'article',
            'title' => "Sample Insight Entry {$i}",
            'slug' => "sample-insight-entry-{$i}",
            'body_markdown' => 'Sample body.',
            'status' => PublishStatus::Published->value,
            'visibility' => Visibility::Public->value,
            'published_at' => now()->subMinutes(20 - $i),
        ]);
    }

    $this->get('/insights')
        ->assertOk()
        ->assertSee('All formats')
        ->assertSee('Research note')
        ->assertSee('aria-label="Pagination"', false)
        ->assertSee('?page=2')
        ->assertSee('Next');

    $this->get('/insights?type=research')
        ->assertOk()
        ->assertSee('Sample Insight Entry 1')
        ->assertDontSee('Sample Insight Entry 2');

    // Preview controller supports skill and full project view
    $skillCat = $profile->skillCategories()->create(['name' => 'Dev', 'slug' => 'dev', 'visibility' => 'private']);
    $skill = Skill::query()->create([
        'skill_category_id' => $skillCat->id,
        'name' => 'Draft Skill Preview',
        'slug' => 'draft-skill-preview',
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);

    $this->actingAs($owner)
        ->get("/control/preview/skill/{$skill->id}")
        ->assertOk()
        ->assertSee('Preview mode')
        ->assertSee('Draft Skill Preview');

    $this->actingAs($owner)
        ->get('/control/insights/analytics?days=30')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('control/insights/Analytics')
            ->has('dailyTrend', 30)
        );
});

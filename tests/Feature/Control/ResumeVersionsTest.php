<?php

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Jobs\GenerateResumePdfJob;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\ResumeItem;
use App\Models\ResumeVariant;
use App\Models\ResumeVersion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('restricts resume version routes to the owner', function () {
    $editor = User::factory()->withTwoFactor()->editor()->create();

    $this->get('/control/resume/versions')->assertRedirect('/login');
    $this->actingAs($editor)->get('/control/resume/versions')->assertForbidden();
});

it('creates immutable version snapshots, increments version numbers, and dispatches pdf job', function () {
    Queue::fake();

    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create(['full_name' => 'Sample Owner']);

    $exp = Experience::query()->create([
        'profile_id' => $profile->id,
        'organization' => 'Original Org',
        'title' => 'Original Title',
        'started_on' => now()->subYear()->toDateString(),
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $variant = ResumeVariant::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Full-Stack Developer',
        'slug' => 'full-stack-developer',
        'visibility' => Visibility::Public->value,
        'template' => 'ats-classic',
    ]);

    ResumeItem::query()->create([
        'resume_variant_id' => $variant->id,
        'itemable_type' => 'experience',
        'itemable_id' => $exp->id,
        'section' => 'experience',
        'sort_order' => 10,
    ]);

    $this->actingAs($owner)
        ->post("/control/resume/variants/{$variant->id}/versions", [
            'label' => 'Initial Release',
            'make_public' => true,
        ])
        ->assertRedirect();

    $v1 = ResumeVersion::query()->firstOrFail();
    expect($v1->version)->toBe('1.0');
    expect($v1->is_public)->toBeTrue();
    expect($v1->snapshot['experience'][0]['title'])->toBe('Original Title');
    Queue::assertPushed(GenerateResumePdfJob::class, fn ($job) => $job->resumeVersionId === $v1->id);

    // Editing snapshot directly is forbidden
    expect(fn () => $v1->update(['snapshot' => ['changed' => true]]))
        ->toThrow(LogicException::class);

    // Editing source experience does NOT change v1 snapshot, and flags profile_changed_since
    $this->travel(5)->seconds();
    $exp->update(['title' => 'Updated Title']);

    expect($v1->fresh()->snapshot['experience'][0]['title'])->toBe('Original Title');

    $this->actingAs($owner)
        ->get('/control/resume/versions')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('control/resume/Versions')
            ->where('versions.0.profile_changed_since', true)
        );

    // Creating a second version increments to 1.1 and unpublishes 1.0
    $this->actingAs($owner)
        ->post("/control/resume/variants/{$variant->id}/versions", [
            'label' => 'Updated Release',
            'make_public' => true,
        ])
        ->assertRedirect();

    $v2 = ResumeVersion::query()->where('version', '1.1')->firstOrFail();
    expect($v2->snapshot['experience'][0]['title'])->toBe('Updated Title');
    expect($v1->fresh()->is_public)->toBeFalse();
    expect($v2->fresh()->is_public)->toBeTrue();
});

it('requires explicit confirmation before creating a public version with non-public items', function () {
    Queue::fake();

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
        'name' => 'Public Variant',
        'slug' => 'public-variant',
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
        ->post("/control/resume/variants/{$variant->id}/versions", [
            'make_public' => true,
        ])
        ->assertSessionHasErrors('confirm_non_public');

    $this->actingAs($owner)
        ->post("/control/resume/variants/{$variant->id}/versions", [
            'make_public' => true,
            'confirm_non_public' => true,
        ])
        ->assertRedirect();

    expect(ResumeVersion::query()->count())->toBe(1);
});

it('generates a PDF on local disk, allows retry on failure, and serves public downloads', function () {
    Storage::fake('local');

    $owner = User::factory()->withTwoFactor()->owner()->create();
    $profile = Profile::factory()->for($owner)->create([
        'full_name' => 'Johirul Islam Shovon',
        'headline' => 'Full-Stack Digital Professional',
    ]);

    $variant = ResumeVariant::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Full-Stack Developer',
        'slug' => 'full-stack-developer',
        'visibility' => Visibility::Public->value,
        'template' => 'ats-classic',
    ]);

    $privateVariant = ResumeVariant::query()->create([
        'profile_id' => $profile->id,
        'name' => 'Internal Notes CV',
        'slug' => 'internal-notes-cv',
        'visibility' => Visibility::Private->value,
        'template' => 'ats-classic',
    ]);

    $version = ResumeVersion::query()->create([
        'resume_variant_id' => $variant->id,
        'version' => '1.0',
        'snapshot' => [
            'variant' => ['id' => $variant->id, 'name' => $variant->name, 'slug' => $variant->slug, 'template' => 'ats-classic'],
            'header' => ['full_name' => 'Johirul Islam Shovon', 'headline' => 'Full-Stack Developer', 'location' => 'Dhaka, Bangladesh', 'email' => 'sample@example.test', 'links' => []],
            'summary' => 'Builds scalable web platforms.',
            'skills' => [['category' => 'Backend', 'items' => ['Laravel', 'MySQL']]],
            'experience' => [],
            'projects' => [],
            'education' => [],
            'certifications' => [],
            'achievements' => [],
        ],
        'pdf_status' => 'failed',
        'pdf_error' => 'Temporary failure',
        'is_public' => true,
        'created_by' => $owner->id,
    ]);

    // Retry clears error and dispatches job (sync in test via direct call)
    Queue::fake();
    $this->actingAs($owner)
        ->post("/control/resume/versions/{$version->id}/retry")
        ->assertRedirect();

    expect($version->fresh()->pdf_status)->toBe('pending');
    expect($version->fresh()->pdf_error)->toBeNull();
    Queue::assertPushed(GenerateResumePdfJob::class);

    // Run job synchronously to verify real mPDF output
    (new GenerateResumePdfJob($version->id))->handle();

    $version->refresh();
    expect($version->pdf_status)->toBe('ready');
    expect($version->pdf_path)->toBe("resumes/{$variant->id}/v-1.0.pdf");
    Storage::disk('local')->assertExists($version->pdf_path);

    // Public pages and download
    $this->get('/resume')
        ->assertOk()
        ->assertSee('Full-Stack Developer')
        ->assertDontSee('Internal Notes CV');

    $this->get("/resume/{$variant->slug}")
        ->assertOk()
        ->assertSee('Johirul Islam Shovon')
        ->assertSee('Builds scalable web platforms.')
        ->assertSee('Download PDF')
        ->assertSee('resume-print-sheet')
        ->assertSee('resume-print-header');

    $download = $this->get("/resume/{$variant->slug}/download");
    $download->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition', 'attachment; filename=Johirul-Islam-Shovon-Full-Stack-Developer-Resume.pdf');

    // Private variant stays 404 to guests
    $this->get("/resume/{$privateVariant->slug}")->assertNotFound();
    $this->get("/resume/{$privateVariant->slug}/download")->assertNotFound();
});

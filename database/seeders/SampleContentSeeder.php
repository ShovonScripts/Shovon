<?php

namespace Database\Seeders;

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\RoleName;
use App\Enums\SkillLevel;
use App\Enums\Visibility;
use App\Jobs\GenerateResumePdfJob;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\CreativeCategory;
use App\Models\CreativeWork;
use App\Models\Education;
use App\Models\Experience;
use App\Models\NavigationItem;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ResumeItem;
use App\Models\ResumeVariant;
use App\Models\ResumeVersion;
use App\Models\SeoMeta;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SkillEvidence;
use App\Models\SocialLink;
use App\Models\Tool;
use App\Models\User;
use App\Resume\ResumeSnapshotBuilder;
use App\Sections\SectionRegistry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleContentSeeder extends Seeder
{
    /**
     * Populate every module with obviously fake placeholder data for local browser preview.
     * Strictly refuses to run outside local/testing environments (AGENTS.md).
     */
    public function run(SectionRegistry $sections, ResumeSnapshotBuilder $snapshotBuilder): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('SampleContentSeeder only runs in local or testing environments.');

            return;
        }

        $this->call(RoleSeeder::class);

        $owner = User::query()->whereHas('roles', fn ($q) => $q->where('name', RoleName::Owner->value))->first();
        if (! $owner) {
            $owner = User::query()->firstOrCreate(
                ['email' => 'owner@example.test'],
                [
                    'name' => 'Sample Owner',
                    'password' => Hash::make('ChangeMe123!'),
                    'email_verified_at' => now(),
                ]
            );
            $owner->assignRole(RoleName::Owner->value);
        }

        $profile = Profile::query()->firstOrCreate(
            ['user_id' => $owner->id],
            [
                'full_name' => 'Johirul Islam Shovon (Sample)',
                'slug' => 'johirul-islam-shovon-sample',
                'headline' => 'Sample Full-Stack Developer & Systems Builder',
                'subheadline' => 'Placeholder headline — replace with your real positioning in /control.',
                'short_bio' => 'This is obviously fake sample biography text for previewing layout, spacing, and typography locally before entering real content.',
                'long_bio' => "This is a sample long biography paragraph. Replace it in Control Center under Identity → Profile.\n\nNo real employer details, metrics, dates, or client names are included in this seed.",
                'city' => 'Sample City',
                'country' => 'Bangladesh',
                'public_email' => 'sample@example.test',
                'availability' => 'Sample availability status',
            ]
        );

        // Social links
        $socialLinks = [
            ['platform' => 'github', 'url' => 'https://github.com/example', 'sort_order' => 0],
            ['platform' => 'linkedin', 'url' => 'https://linkedin.com/in/example', 'sort_order' => 1],
            ['platform' => 'website', 'url' => 'https://example.test', 'sort_order' => 2],
        ];
        foreach ($socialLinks as $link) {
            SocialLink::query()->firstOrCreate(
                ['profile_id' => $profile->id, 'platform' => $link['platform']],
                [...$link, 'is_visible' => true]
            );
        }

        // Starter draft taxonomy (private, no assumed levels)
        $this->call(SkillTaxonomySeeder::class);

        // Sample tools
        $tools = collect(['Laravel', 'Vue.js', 'MySQL', 'Tailwind CSS', 'TypeScript'])->mapWithKeys(function (string $name): array {
            $tool = Tool::query()->firstOrCreate(
                ['slug' => str($name)->slug()->toString()],
                ['name' => $name, 'url' => 'https://example.test']
            );

            return [$name => $tool];
        });

        // Public sample skill category + sample skills (honest placeholders)
        $sampleCategory = SkillCategory::query()->firstOrCreate(
            ['slug' => 'software-and-technology'],
            [
                'profile_id' => $profile->id,
                'name' => 'Software & Technology',
                'is_lead' => true,
                'sort_order' => 0,
                'visibility' => Visibility::Public->value,
            ]
        );
        $sampleCategory->update(['visibility' => Visibility::Public->value, 'is_lead' => true]);

        $skillA = Skill::query()->firstOrCreate(
            ['slug' => 'full-stack-web'],
            [
                'skill_category_id' => $sampleCategory->id,
                'name' => 'Full-Stack Web',
                'description' => 'Sample skill description for local layout verification.',
                'level' => SkillLevel::Advanced->value,
                'started_on' => now()->subYears(3)->toDateString(),
                'is_featured' => true,
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 0,
            ]
        );
        $skillA->update([
            'description' => $skillA->description ?: 'Sample skill description for local layout verification.',
            'level' => SkillLevel::Advanced->value,
            'started_on' => $skillA->started_on ?: now()->subYears(3)->toDateString(),
            'is_featured' => true,
            'status' => PublishStatus::Published->value,
            'visibility' => Visibility::Public->value,
            'published_at' => now()->subDay(),
        ]);
        $skillA->tools()->syncWithoutDetaching([$tools['Laravel']->id, $tools['Vue.js']->id, $tools['MySQL']->id]);

        $skillB = Skill::query()->firstOrCreate(
            ['slug' => 'databases'],
            [
                'skill_category_id' => $sampleCategory->id,
                'name' => 'Databases',
                'description' => 'Sample database skill description for local preview.',
                'level' => SkillLevel::Intermediate->value,
                'started_on' => now()->subYears(2)->toDateString(),
                'is_featured' => true,
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 1,
            ]
        );
        $skillB->update([
            'description' => $skillB->description ?: 'Sample database skill description for local preview.',
            'level' => SkillLevel::Intermediate->value,
            'started_on' => $skillB->started_on ?: now()->subYears(2)->toDateString(),
            'is_featured' => true,
            'status' => PublishStatus::Published->value,
            'visibility' => Visibility::Public->value,
            'published_at' => now()->subDay(),
        ]);
        $skillB->tools()->syncWithoutDetaching([$tools['MySQL']->id]);

        // Experience
        $exp1 = Experience::query()->firstOrCreate(
            ['organization' => 'Sample Organization A', 'title' => 'Sample Software Developer'],
            [
                'profile_id' => $profile->id,
                'industry' => 'Sample Industry',
                'location' => 'Sample City',
                'summary' => 'Sample role description for previewing the experience timeline locally.',
                'started_on' => now()->subMonths(18)->toDateString(),
                'ended_on' => null,
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 0,
            ]
        );
        if ($exp1->responsibilities()->count() === 0) {
            $exp1->responsibilities()->createMany([
                ['type' => 'responsibility', 'body' => 'Sample responsibility item one (placeholder).', 'sort_order' => 0],
                ['type' => 'responsibility', 'body' => 'Sample responsibility item two (placeholder).', 'sort_order' => 1],
            ]);
        }

        $exp2 = Experience::query()->firstOrCreate(
            ['organization' => 'Sample Organization B', 'title' => 'Sample Junior Builder'],
            [
                'profile_id' => $profile->id,
                'industry' => 'Sample Sector',
                'location' => 'Remote (Sample)',
                'summary' => 'Earlier sample role for testing multi-item experience layout.',
                'started_on' => now()->subYears(3)->toDateString(),
                'ended_on' => now()->subMonths(19)->toDateString(),
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 1,
            ]
        );
        if ($exp2->responsibilities()->count() === 0) {
            $exp2->responsibilities()->create([
                'type' => 'responsibility',
                'body' => 'Sample earlier responsibility (placeholder).',
                'sort_order' => 0,
            ]);
        }

        // Education
        $edu = Education::query()->firstOrCreate(
            ['institution' => 'Sample University', 'qualification' => 'Sample Degree Program'],
            [
                'profile_id' => $profile->id,
                'field' => 'Sample Field of Study',
                'started_on' => now()->subYears(6)->toDateString(),
                'ended_on' => now()->subYears(2)->toDateString(),
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 0,
            ]
        );

        // Certification
        $cert = Certification::query()->firstOrCreate(
            ['name' => 'Sample Certification A', 'issuer' => 'Sample Issuer'],
            [
                'profile_id' => $profile->id,
                'issued_on' => now()->subYear()->toDateString(),
                'credential_url' => 'https://example.test/credential',
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 0,
            ]
        );

        // Achievement
        $ach = Achievement::query()->firstOrCreate(
            ['title' => 'Sample Achievement A'],
            [
                'profile_id' => $profile->id,
                'awarded_by' => 'Sample Committee',
                'achieved_on' => now()->subMonths(10)->toDateString(),
                'description' => 'Sample achievement description (placeholder).',
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 0,
            ]
        );

        // Project categories & sample projects (including one confidential draft to verify gating)
        $projCat = ProjectCategory::query()->firstOrCreate(
            ['slug' => 'web-platforms'],
            ['name' => 'Web Platforms', 'sort_order' => 0]
        );

        $projectA = Project::query()->firstOrCreate(
            ['slug' => 'sample-project-a'],
            [
                'profile_id' => $profile->id,
                'project_category_id' => $projCat->id,
                'experience_id' => $exp1->id,
                'title' => 'Sample Project A',
                'outcome_line' => 'Sample one-line outcome description for cards and hero preview.',
                'role' => 'Sample Lead Developer',
                'problem' => 'Sample problem statement explaining what needed to be solved.',
                'constraints' => 'Sample constraint note (placeholder).',
                'approach' => 'Sample technical approach summary (placeholder).',
                'contribution' => 'Sample individual contribution summary (placeholder).',
                'result' => 'Sample result text without fabricated numbers.',
                'retrospective' => 'Sample retrospective note for future iteration.',
                'started_on' => now()->subMonths(12)->toDateString(),
                'ended_on' => now()->subMonths(6)->toDateString(),
                'state' => 'live',
                'live_url' => 'https://example.test/project-a',
                'repo_url' => 'https://github.com/example/sample-project-a',
                'permission_status' => PermissionStatus::NotRequired->value,
                'is_featured' => true,
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 0,
            ]
        );
        $projectA->tools()->syncWithoutDetaching([$tools['Laravel']->id, $tools['Vue.js']->id, $tools['MySQL']->id, $tools['Tailwind CSS']->id]);

        $projectB = Project::query()->firstOrCreate(
            ['slug' => 'sample-project-b'],
            [
                'profile_id' => $profile->id,
                'project_category_id' => $projCat->id,
                'title' => 'Sample Project B',
                'outcome_line' => 'Another sample project card for testing grid balance.',
                'role' => 'Sample Contributor',
                'problem' => 'Sample problem description for Project B.',
                'approach' => 'Sample approach description for Project B.',
                'result' => 'Sample result description for Project B.',
                'state' => 'prototype',
                'permission_status' => PermissionStatus::Granted->value,
                'is_featured' => true,
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 1,
            ]
        );
        $projectB->tools()->syncWithoutDetaching([$tools['TypeScript']->id, $tools['Tailwind CSS']->id]);

        // Private / pending project (should remain hidden on public site)
        Project::query()->firstOrCreate(
            ['slug' => 'sample-confidential-project'],
            [
                'profile_id' => $profile->id,
                'project_category_id' => $projCat->id,
                'title' => 'Sample Confidential Project (Hidden)',
                'outcome_line' => 'Should never appear on public pages.',
                'state' => 'live',
                'permission_status' => PermissionStatus::Pending->value,
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 2,
            ]
        );

        // Skill evidences
        SkillEvidence::query()->firstOrCreate([
            'skill_id' => $skillA->id,
            'evidenceable_type' => $projectA->getMorphClass(),
            'evidenceable_id' => $projectA->id,
        ], ['note' => 'Sample evidence link to Sample Project A.']);

        SkillEvidence::query()->firstOrCreate([
            'skill_id' => $skillB->id,
            'evidenceable_type' => $projectB->getMorphClass(),
            'evidenceable_id' => $projectB->id,
        ], ['note' => 'Sample evidence link to Sample Project B.']);

        // Creative works
        $creativeCat = CreativeCategory::query()->firstOrCreate(
            ['slug' => 'sample-design'],
            ['name' => 'Sample Design', 'sort_order' => 0]
        );
        CreativeWork::query()->firstOrCreate(
            ['slug' => 'sample-creative-work-a'],
            [
                'creative_category_id' => $creativeCat->id,
                'title' => 'Sample Creative Work A',
                'client_name' => 'Sample Client',
                'description' => 'Sample creative gallery item for testing layout and permission gating.',
                'permission_status' => PermissionStatus::Granted->value,
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
                'sort_order' => 0,
            ]
        );

        // Articles & Insights
        $articleCat = ArticleCategory::query()->firstOrCreate(
            ['slug' => 'engineering-notes'],
            ['name' => 'Engineering Notes']
        );
        Article::query()->firstOrCreate(
            ['slug' => 'sample-article-a'],
            [
                'article_category_id' => $articleCat->id,
                'type' => 'article',
                'title' => 'Sample Article A',
                'excerpt' => 'Short sample excerpt for previewing the Insights index card.',
                'body_markdown' => "## Sample Heading\n\nThis is **sample Markdown** content for local testing of the Insights detail page.\n\n- Sample bullet one\n- Sample bullet two",
                'status' => PublishStatus::Published->value,
                'visibility' => Visibility::Public->value,
                'published_at' => now()->subDay(),
            ]
        );

        // Now page
        SiteSetting::setValue('now_page', [
            'title' => 'What I am doing now (Sample)',
            'body_markdown' => "Reviewing this platform locally with placeholder data before entering real content.\n\n- Testing public routes\n- Testing `/control` screens",
            'is_published' => true,
            'updated_at' => now()->toAtomString(),
        ]);

        // Homepage sections registry
        $sections->initializeDefaults('home');

        // Navigation item example
        NavigationItem::query()->firstOrCreate(
            ['location' => 'header', 'url' => '/now'],
            ['label' => 'Now', 'is_enabled' => true, 'sort_order' => 10]
        );

        // SEO meta sample
        SeoMeta::query()->firstOrCreate(
            ['page_key' => 'home'],
            [
                'title' => 'SHOVON — Sample Local Preview',
                'description' => 'Local preview environment populated with obviously fake placeholder records.',
                'noindex' => false,
            ]
        );

        // Resume variant + immutable version + generated PDF
        $variant = ResumeVariant::query()->firstOrCreate(
            ['slug' => 'sample-general-resume'],
            [
                'profile_id' => $profile->id,
                'name' => 'Sample General',
                'headline' => 'Sample Full-Stack Developer',
                'summary' => 'Sample resume summary text for local PDF and web preview.',
                'visibility' => Visibility::Public->value,
                'template' => 'ats-classic',
            ]
        );

        $resumeBindings = [
            ['section' => 'skills', 'model' => $skillA, 'sort' => 0],
            ['section' => 'skills', 'model' => $skillB, 'sort' => 1],
            ['section' => 'experience', 'model' => $exp1, 'sort' => 0],
            ['section' => 'experience', 'model' => $exp2, 'sort' => 1],
            ['section' => 'projects', 'model' => $projectA, 'sort' => 0],
            ['section' => 'projects', 'model' => $projectB, 'sort' => 1],
            ['section' => 'education', 'model' => $edu, 'sort' => 0],
            ['section' => 'certifications', 'model' => $cert, 'sort' => 0],
            ['section' => 'achievements', 'model' => $ach, 'sort' => 0],
        ];
        foreach ($resumeBindings as $binding) {
            ResumeItem::query()->firstOrCreate([
                'resume_variant_id' => $variant->id,
                'section' => $binding['section'],
                'itemable_type' => $binding['model']->getMorphClass(),
                'itemable_id' => $binding['model']->id,
            ], [
                'sort_order' => $binding['sort'],
            ]);
        }

        if ($variant->versions()->count() === 0) {
            $snapshot = $snapshotBuilder->build($variant->fresh(['profile.socialLinks', 'items.itemable']));
            $version = ResumeVersion::query()->create([
                'resume_variant_id' => $variant->id,
                'version' => 1,
                'label' => 'Sample v1',
                'snapshot' => $snapshot,
                'pdf_status' => 'pending',
                'is_public' => true,
                'created_by' => $owner->id,
            ]);
            GenerateResumePdfJob::dispatchSync($version->id);
        }

        // Sample inbox message (local preview)
        ContactMessage::query()->firstOrCreate(
            ['email' => 'sender@example.test', 'subject' => 'Sample Inquiry'],
            [
                'name' => 'Sample Sender',
                'company' => 'Sample Company',
                'message' => 'This is a placeholder message for testing the Control Center inbox.',
                'status' => 'new',
                'ip_hash' => ContactMessage::hashIp('127.0.0.1'),
            ]
        );
    }
}

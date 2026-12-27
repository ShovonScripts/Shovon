<?php

use App\Http\Controllers\Control\AchievementController;
use App\Http\Controllers\Control\ActivityLogController;
use App\Http\Controllers\Control\AnalyticsController;
use App\Http\Controllers\Control\ArticleController;
use App\Http\Controllers\Control\CertificationController;
use App\Http\Controllers\Control\CreativeWorkController;
use App\Http\Controllers\Control\DashboardController;
use App\Http\Controllers\Control\DataExportController;
use App\Http\Controllers\Control\DocumentController;
use App\Http\Controllers\Control\EducationController;
use App\Http\Controllers\Control\ExperienceController;
use App\Http\Controllers\Control\InboxController;
use App\Http\Controllers\Control\LoginHistoryController;
use App\Http\Controllers\Control\MediaController;
use App\Http\Controllers\Control\NavigationItemController;
use App\Http\Controllers\Control\NowController;
use App\Http\Controllers\Control\PageSectionController;
use App\Http\Controllers\Control\PreviewController;
use App\Http\Controllers\Control\ProfileController;
use App\Http\Controllers\Control\ProjectCategoryController;
use App\Http\Controllers\Control\ProjectController;
use App\Http\Controllers\Control\ResumeItemController;
use App\Http\Controllers\Control\ResumeVariantController;
use App\Http\Controllers\Control\ResumeVersionController;
use App\Http\Controllers\Control\RevisionController;
use App\Http\Controllers\Control\SeoController;
use App\Http\Controllers\Control\SkillCategoryController;
use App\Http\Controllers\Control\SkillController;
use App\Http\Controllers\Control\SkillEvidenceController;
use App\Http\Controllers\Control\SocialLinkController;
use App\Http\Controllers\Control\SystemSettingsController;
use App\Http\Controllers\Control\ToolController;
use Illuminate\Support\Facades\Route;

Route::prefix('control')
    ->name('control.')
    ->middleware(['auth', 'verified', 'role:owner|editor'])
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        // Identity
        Route::get('/identity/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/identity/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/identity/social-links', [SocialLinkController::class, 'index'])->name('social-links.index');
        Route::post('/identity/social-links', [SocialLinkController::class, 'store'])->name('social-links.store');
        Route::put('/identity/social-links/{socialLink}', [SocialLinkController::class, 'update'])->name('social-links.update');
        Route::delete('/identity/social-links/{socialLink}', [SocialLinkController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('social-links.destroy');

        // Career
        Route::get('/career/experience', [ExperienceController::class, 'index'])->name('experience.index');
        Route::post('/career/experience', [ExperienceController::class, 'store'])->name('experience.store');
        Route::put('/career/experience/{experience}', [ExperienceController::class, 'update'])->name('experience.update');
        Route::delete('/career/experience/{experience}', [ExperienceController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('experience.destroy');

        Route::get('/career/education', [EducationController::class, 'index'])->name('education.index');
        Route::post('/career/education', [EducationController::class, 'store'])->name('education.store');
        Route::put('/career/education/{education}', [EducationController::class, 'update'])->name('education.update');
        Route::delete('/career/education/{education}', [EducationController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('education.destroy');

        Route::get('/career/certifications', [CertificationController::class, 'index'])->name('certifications.index');
        Route::post('/career/certifications', [CertificationController::class, 'store'])->name('certifications.store');
        Route::put('/career/certifications/{certification}', [CertificationController::class, 'update'])->name('certifications.update');
        Route::delete('/career/certifications/{certification}', [CertificationController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('certifications.destroy');

        Route::get('/career/achievements', [AchievementController::class, 'index'])->name('achievements.index');
        Route::post('/career/achievements', [AchievementController::class, 'store'])->name('achievements.store');
        Route::put('/career/achievements/{achievement}', [AchievementController::class, 'update'])->name('achievements.update');
        Route::delete('/career/achievements/{achievement}', [AchievementController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('achievements.destroy');

        // Capabilities
        Route::get('/capabilities/categories', [SkillCategoryController::class, 'index'])->name('skill-categories.index');
        Route::post('/capabilities/categories', [SkillCategoryController::class, 'store'])->name('skill-categories.store');
        Route::put('/capabilities/categories/{skillCategory}', [SkillCategoryController::class, 'update'])->name('skill-categories.update');
        Route::delete('/capabilities/categories/{skillCategory}', [SkillCategoryController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('skill-categories.destroy');

        Route::get('/capabilities/skills', [SkillController::class, 'index'])->name('skills.index');
        Route::post('/capabilities/skills', [SkillController::class, 'store'])->name('skills.store');
        Route::put('/capabilities/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
        Route::delete('/capabilities/skills/{skill}', [SkillController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('skills.destroy');
        Route::post('/capabilities/skills/{skill}/evidences', [SkillEvidenceController::class, 'store'])
            ->name('skills.evidences.store');
        Route::delete('/capabilities/skills/{skill}/evidences/{evidence}', [SkillEvidenceController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('skills.evidences.destroy');

        Route::get('/capabilities/tools', [ToolController::class, 'index'])->name('tools.index');
        Route::post('/capabilities/tools', [ToolController::class, 'store'])->name('tools.store');
        Route::put('/capabilities/tools/{tool}', [ToolController::class, 'update'])->name('tools.update');
        Route::delete('/capabilities/tools/{tool}', [ToolController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('tools.destroy');

        // Work
        Route::get('/work/project-categories', [ProjectCategoryController::class, 'index'])->name('project-categories.index');
        Route::post('/work/project-categories', [ProjectCategoryController::class, 'store'])->name('project-categories.store');
        Route::put('/work/project-categories/{projectCategory}', [ProjectCategoryController::class, 'update'])->name('project-categories.update');
        Route::delete('/work/project-categories/{projectCategory}', [ProjectCategoryController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('project-categories.destroy');

        Route::get('/work/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::post('/work/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::put('/work/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/work/projects/{project}', [ProjectController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('projects.destroy');
        Route::post('/work/projects/{project}/gallery', [ProjectController::class, 'storeGallery'])->name('projects.gallery.store');
        Route::delete('/work/projects/{project}/gallery/{media}', [ProjectController::class, 'destroyGallery'])
            ->middleware('can:delete-content')
            ->name('projects.gallery.destroy');

        // Resume — Variants & item selection
        Route::get('/resume/variants', [ResumeVariantController::class, 'index'])->name('resume-variants.index');
        Route::post('/resume/variants', [ResumeVariantController::class, 'store'])->name('resume-variants.store');
        Route::get('/resume/variants/{resumeVariant}', [ResumeVariantController::class, 'edit'])->name('resume-variants.edit');
        Route::get('/resume/variants/{resumeVariant}/preview', [ResumeVariantController::class, 'preview'])->name('resume-variants.preview');
        Route::put('/resume/variants/{resumeVariant}', [ResumeVariantController::class, 'update'])->name('resume-variants.update');
        Route::post('/resume/variants/{resumeVariant}/duplicate', [ResumeVariantController::class, 'duplicate'])->name('resume-variants.duplicate');
        Route::delete('/resume/variants/{resumeVariant}', [ResumeVariantController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('resume-variants.destroy');

        Route::post('/resume/variants/{resumeVariant}/items', [ResumeItemController::class, 'store'])->name('resume-items.store');
        Route::put('/resume/variants/{resumeVariant}/items/{resumeItem}', [ResumeItemController::class, 'update'])->name('resume-items.update');
        Route::post('/resume/variants/{resumeVariant}/items/reorder', [ResumeItemController::class, 'reorder'])->name('resume-items.reorder');
        Route::delete('/resume/variants/{resumeVariant}/items/{resumeItem}', [ResumeItemController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('resume-items.destroy');

        // Resume — Versions & PDFs (owner only)
        Route::middleware(['role:owner', 'can:manage-resume-versions'])->group(function () {
            Route::get('/resume/versions', [ResumeVersionController::class, 'index'])->name('resume-versions.index');
            Route::post('/resume/variants/{resumeVariant}/versions', [ResumeVersionController::class, 'store'])->name('resume-versions.store');
            Route::post('/resume/versions/{resumeVersion}/publish', [ResumeVersionController::class, 'publish'])->name('resume-versions.publish');
            Route::post('/resume/versions/{resumeVersion}/retry', [ResumeVersionController::class, 'retry'])->name('resume-versions.retry');
            Route::get('/resume/versions/{resumeVersion}/download', [ResumeVersionController::class, 'download'])->name('resume-versions.download');
        });

        // Preview unpublished content (signed-in owner/editor only)
        Route::get('/preview/{type}/{id}', PreviewController::class)
            ->whereNumber('id')
            ->name('preview');

        // Content — Creative works
        Route::get('/content/creative', [CreativeWorkController::class, 'index'])->name('creative.index');
        Route::post('/content/creative/categories', [CreativeWorkController::class, 'storeCategory'])->name('creative.categories.store');
        Route::post('/content/creative', [CreativeWorkController::class, 'store'])->name('creative.store');
        Route::put('/content/creative/{creativeWork}', [CreativeWorkController::class, 'update'])->name('creative.update');
        Route::post('/content/creative/{creativeWork}/gallery', [CreativeWorkController::class, 'storeGallery'])->name('creative.gallery.store');
        Route::delete('/content/creative/{creativeWork}/gallery/{media}', [CreativeWorkController::class, 'destroyGallery'])
            ->middleware('can:delete-content')
            ->name('creative.gallery.destroy');
        Route::delete('/content/creative/{creativeWork}', [CreativeWorkController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('creative.destroy');

        // Content — Articles & insights
        Route::get('/content/articles', [ArticleController::class, 'index'])->name('articles.index');
        Route::post('/content/articles/categories', [ArticleController::class, 'storeCategory'])->name('articles.categories.store');
        Route::post('/content/articles/preview-markdown', [ArticleController::class, 'previewMarkdown'])->name('articles.preview-markdown');
        Route::post('/content/articles', [ArticleController::class, 'store'])->name('articles.store');
        Route::put('/content/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
        Route::delete('/content/articles/{article}', [ArticleController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('articles.destroy');

        // Content — Now page, Navigation editor, Documents
        Route::get('/content/now', [NowController::class, 'edit'])->name('now.edit');
        Route::put('/content/now', [NowController::class, 'update'])->name('now.update');

        Route::get('/content/navigation', [NavigationItemController::class, 'index'])->name('navigation.index');
        Route::post('/content/navigation', [NavigationItemController::class, 'store'])->name('navigation.store');
        Route::put('/content/navigation/{navigationItem}', [NavigationItemController::class, 'update'])->name('navigation.update');
        Route::delete('/content/navigation/{navigationItem}', [NavigationItemController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('navigation.destroy');

        Route::get('/content/documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::post('/content/documents', [DocumentController::class, 'store'])->name('documents.store');
        Route::get('/content/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
        Route::delete('/content/documents/{document}', [DocumentController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('documents.destroy');

        // Site — Homepage sections
        Route::get('/site/homepage-sections', [PageSectionController::class, 'index'])->name('homepage-sections.index');
        Route::post('/site/homepage-sections/initialize', [PageSectionController::class, 'initialize'])->name('homepage-sections.initialize');
        Route::post('/site/homepage-sections/reorder', [PageSectionController::class, 'reorder'])->name('homepage-sections.reorder');
        Route::post('/site/homepage-sections', [PageSectionController::class, 'store'])->name('homepage-sections.store');
        Route::put('/site/homepage-sections/{pageSection}', [PageSectionController::class, 'update'])->name('homepage-sections.update');
        Route::delete('/site/homepage-sections/{pageSection}', [PageSectionController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('homepage-sections.destroy');

        // Site — Media library
        Route::get('/site/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/site/media', [MediaController::class, 'store'])->name('media.store');
        Route::patch('/site/media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::get('/site/media/{media}/file', [MediaController::class, 'file'])->name('media.file');
        Route::delete('/site/media/{media}', [MediaController::class, 'destroy'])
            ->middleware('can:delete-content')
            ->name('media.destroy');

        // Site — SEO & redirects
        Route::get('/site/seo', [SeoController::class, 'index'])->name('seo.index');
        Route::post('/site/seo/pages', [SeoController::class, 'upsertPage'])->name('seo.pages.upsert');
        Route::post('/site/seo/redirects', [SeoController::class, 'storeRedirect'])->name('seo.redirects.store');
        Route::delete('/site/seo/redirects/{redirect}', [SeoController::class, 'destroyRedirect'])
            ->middleware('can:delete-content')
            ->name('seo.redirects.destroy');

        // Site — Inbox (owner only)
        Route::middleware(['role:owner', 'can:manage-inbox'])->group(function () {
            Route::get('/site/inbox', [InboxController::class, 'index'])->name('inbox.index');
            Route::patch('/site/inbox/{contactMessage}', [InboxController::class, 'update'])->name('inbox.update');
            Route::delete('/site/inbox/{contactMessage}', [InboxController::class, 'destroy'])->name('inbox.destroy');
        });

        // Insights — Cookieless analytics (owner only)
        Route::middleware(['role:owner', 'can:manage-system'])->group(function () {
            Route::get('/insights/analytics', AnalyticsController::class)->name('insights.analytics');
        });

        // System (owner only)
        Route::middleware(['role:owner', 'can:manage-system'])->group(function () {
            Route::get('/system/activity', ActivityLogController::class)->name('system.activity');
            Route::get('/system/login-history', LoginHistoryController::class)->name('system.login-history');
            Route::get('/system/revisions', [RevisionController::class, 'index'])->name('system.revisions.index');
            Route::post('/system/revisions/{revision}/restore', [RevisionController::class, 'restore'])->name('system.revisions.restore');
            Route::get('/system/export', [DataExportController::class, 'index'])->name('system.export.index');
            Route::get('/system/export/json', [DataExportController::class, 'json'])->name('system.export.json');
            Route::get('/system/export/csv', [DataExportController::class, 'csv'])->name('system.export.csv');

            Route::get('/system/settings', [SystemSettingsController::class, 'edit'])->name('system.settings');
            Route::post('/system/settings', [SystemSettingsController::class, 'update'])->name('system.settings.update');
            Route::post('/system/settings/backup', [SystemSettingsController::class, 'runBackup'])->name('system.settings.backup');
        });
    });

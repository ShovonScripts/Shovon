<?php

namespace App\Providers;

use App\Enums\RoleName;
use App\Listeners\RecordBackupStatus;
use App\Listeners\RecordLoginEvent;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\CreativeCategory;
use App\Models\CreativeWork;
use App\Models\Document;
use App\Models\Education;
use App\Models\Experience;
use App\Models\NavigationItem;
use App\Models\PageSection;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Redirect;
use App\Models\ResumeItem;
use App\Models\ResumeVariant;
use App\Models\ResumeVersion;
use App\Models\SeoMeta;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Spatie\Backup\Events\BackupHasFailed;
use Spatie\Backup\Events\BackupWasSuccessful;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        Relation::morphMap([
            'user' => User::class,
            'profile' => Profile::class,
            'social_link' => SocialLink::class,
            'experience' => Experience::class,
            'education' => Education::class,
            'certification' => Certification::class,
            'achievement' => Achievement::class,
            'skill_category' => SkillCategory::class,
            'skill' => Skill::class,
            'tool' => Tool::class,
            'project_category' => ProjectCategory::class,
            'project' => Project::class,
            'page_section' => PageSection::class,
            'resume_variant' => ResumeVariant::class,
            'resume_item' => ResumeItem::class,
            'resume_version' => ResumeVersion::class,
            'contact_message' => ContactMessage::class,
            'seo_meta' => SeoMeta::class,
            'redirect' => Redirect::class,
            'article_category' => ArticleCategory::class,
            'article' => Article::class,
            'creative_category' => CreativeCategory::class,
            'creative_work' => CreativeWork::class,
            'navigation_item' => NavigationItem::class,
            'document' => Document::class,
        ]);

        RateLimiter::for('contact', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip() ?: 'unknown');
        });

        Gate::define('manage-content', fn (User $user): bool => $user->hasAnyRole([
            RoleName::Owner->value,
            RoleName::Editor->value,
        ]));

        Gate::define('publish-content', fn (User $user): bool => $user->hasRole(RoleName::Owner->value));
        Gate::define('delete-content', fn (User $user): bool => $user->hasRole(RoleName::Owner->value));
        Gate::define('manage-resume-versions', fn (User $user): bool => $user->hasRole(RoleName::Owner->value));
        Gate::define('manage-inbox', fn (User $user): bool => $user->hasRole(RoleName::Owner->value));
        Gate::define('manage-system', fn (User $user): bool => $user->hasRole(RoleName::Owner->value));

        Event::listen(Login::class, [RecordLoginEvent::class, 'handleLogin']);
        Event::listen(Failed::class, [RecordLoginEvent::class, 'handleFailed']);
        Event::listen(Logout::class, [RecordLoginEvent::class, 'handleLogout']);
        Event::listen(BackupWasSuccessful::class, [RecordBackupStatus::class, 'handleSuccess']);
        Event::listen(BackupHasFailed::class, [RecordBackupStatus::class, 'handleFailure']);
    }
}

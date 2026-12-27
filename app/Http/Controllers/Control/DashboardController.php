<?php

namespace App\Http\Controllers\Control;

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\CreativeWork;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Render the Shovon Control Center overview dashboard.
     */
    public function __invoke(Request $request): Response
    {
        $featuredSkillsMissingEvidence = Skill::query()
            ->published()
            ->where('is_featured', true)
            ->with('evidences.evidenceable')
            ->get()
            ->filter(fn (Skill $skill) => ! $skill->hasPublicEvidence())
            ->count();

        $drafts = collect([
            Experience::class,
            Education::class,
            Certification::class,
            Achievement::class,
            Skill::class,
            Project::class,
            CreativeWork::class,
            Article::class,
        ])->sum(fn (string $modelClass) => $modelClass::query()
            ->where('status', '!=', PublishStatus::Published->value)
            ->count());

        $profile = Profile::query()
            ->with([
                'media',
                'socialLinks' => fn ($q) => $q->where('is_visible', true),
            ])
            ->first();

        $lastBackup = SiteSetting::getValue('last_backup');
        $lastBackupStatus = null;
        if (is_array($lastBackup) && ! empty($lastBackup['status'])) {
            $statusWord = $lastBackup['status'] === 'ok' ? 'Healthy' : 'Failed';
            $timeSuffix = '';
            if (! empty($lastBackup['ran_at'])) {
                try {
                    $timeSuffix = ' · '.Carbon::parse((string) $lastBackup['ran_at'])
                        ->timezone('Asia/Dhaka')
                        ->format('M j, H:i');
                } catch (\Throwable) {
                    $timeSuffix = '';
                }
            }
            $lastBackupStatus = $statusWord.$timeSuffix;
        }

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $hasDomain = is_string($appHost) && $appHost !== '' && ! in_array($appHost, ['localhost', '127.0.0.1'], true);

        return Inertia::render('control/Dashboard', [
            'stats' => [
                'drafts' => $drafts,
                'unread_messages' => ContactMessage::query()->where('status', 'new')->count(),
                'featured_skills_without_evidence' => $featuredSkillsMissingEvidence,
                'projects_awaiting_permission' => Project::query()->where('permission_status', PermissionStatus::Pending->value)->count(),
                'last_backup_status' => $lastBackupStatus,
            ],
            'checklist' => [
                [
                    'label' => 'Portrait photo and short (50 words) and long (250 words) bio',
                    'done' => (bool) ($profile && $profile->getFirstMedia('portrait') && filled($profile->short_bio) && filled($profile->long_bio)),
                    'href' => '/control/identity/profile',
                ],
                [
                    'label' => 'Work history: employer, title, dates, responsibilities, verified outcomes',
                    'done' => Experience::query()->published()->exists(),
                    'href' => '/control/career/experience',
                ],
                [
                    'label' => 'Education, courses, certifications',
                    'done' => Education::query()->published()->exists() || Certification::query()->published()->exists(),
                    'href' => '/control/career/education',
                ],
                [
                    'label' => 'Skill list with honest levels',
                    'done' => Skill::query()->published()->exists(),
                    'href' => '/control/capabilities/skills',
                ],
                [
                    'label' => '3-5 case studies with safe screenshots and permission status',
                    'done' => Project::query()->published()->count() >= 3,
                    'href' => '/control/work/projects',
                ],
                [
                    'label' => '6-12 creative works with client permission where needed',
                    'done' => CreativeWork::query()->published()->count() >= 6,
                    'href' => '/control/content/creative',
                ],
                [
                    'label' => 'Public email, social links, phone (only if public)',
                    'done' => (bool) ($profile && filled($profile->public_email) && $profile->socialLinks->isNotEmpty()),
                    'href' => '/control/identity/social-links',
                ],
                [
                    'label' => 'Domain name',
                    'done' => $hasDomain,
                    'href' => '/control/system/settings',
                ],
            ],
            'isOwner' => $request->user()->isOwner(),
        ]);
    }
}

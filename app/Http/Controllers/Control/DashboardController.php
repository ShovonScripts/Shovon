<?php

namespace App\Http\Controllers\Control;

use App\Enums\PermissionStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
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

        return Inertia::render('control/Dashboard', [
            'stats' => [
                'drafts' => 0,
                'unread_messages' => ContactMessage::query()->where('status', 'new')->count(),
                'featured_skills_without_evidence' => $featuredSkillsMissingEvidence,
                'projects_awaiting_permission' => Project::query()->where('permission_status', PermissionStatus::Pending->value)->count(),
                'last_backup_status' => null,
            ],
            'checklist' => [
                ['label' => 'Portrait photo and short (50 words) and long (250 words) bio', 'done' => false],
                ['label' => 'Work history: employer, title, dates, responsibilities, verified outcomes', 'done' => false],
                ['label' => 'Education, courses, certifications', 'done' => false],
                ['label' => 'Skill list with honest levels', 'done' => false],
                ['label' => '3-5 case studies with safe screenshots and permission status', 'done' => false],
                ['label' => '6-12 creative works with client permission where needed', 'done' => false],
                ['label' => 'Public email, social links, phone (only if public)', 'done' => false],
                ['label' => 'Domain name', 'done' => false],
            ],
            'isOwner' => $request->user()->isOwner(),
        ]);
    }
}

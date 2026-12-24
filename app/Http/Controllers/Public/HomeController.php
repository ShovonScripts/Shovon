<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Experience;
use App\Models\Profile;
use App\ViewModels\ExperienceViewModel;
use App\ViewModels\ProfileViewModel;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $profile = Profile::query()
            ->with([
                'media',
                'socialLinks' => fn ($query) => $query->where('is_visible', true)->orderBy('sort_order')->orderBy('id'),
            ])
            ->first();

        $experiencesQuery = Experience::query()->published();
        $hasMoreExperience = (clone $experiencesQuery)->count() > 3;

        $experiences = $experiencesQuery
            ->with('responsibilities')
            ->orderBy('sort_order')
            ->orderByDesc('started_on')
            ->limit(3)
            ->get()
            ->map(fn (Experience $experience) => ExperienceViewModel::fromModel($experience))
            ->all();

        $achievements = Achievement::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('achieved_on')
            ->limit(4)
            ->get()
            ->map(fn (Achievement $ach) => [
                'title' => $ach->title,
                'awarded_by' => $ach->awarded_by,
                'achieved_on' => $ach->achieved_on?->format('M Y'),
                'description' => $ach->description,
            ])
            ->all();

        return view('public.home', [
            'profile' => ProfileViewModel::fromModel($profile),
            'experiences' => $experiences,
            'hasMoreExperience' => $hasMoreExperience,
            'achievements' => $achievements,
        ]);
    }
}

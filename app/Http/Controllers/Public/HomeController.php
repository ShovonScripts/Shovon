<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Sections\SectionRegistry;
use App\ViewModels\ProfileViewModel;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(SectionRegistry $registry): View
    {
        $profile = Profile::query()
            ->with([
                'media',
                'socialLinks' => fn ($query) => $query->where('is_visible', true)->orderBy('sort_order')->orderBy('id'),
            ])
            ->first();

        $sections = $registry->resolveForPage('home', $profile);

        $hasAnyPublishedContent = ! is_null($profile)
            || Experience::query()->published()->exists()
            || Achievement::query()->published()->exists()
            || Project::query()->published()->exists()
            || Skill::query()->published()->exists();

        return view('public.home', [
            'profile' => ProfileViewModel::fromModel($profile),
            'sections' => $sections,
            'hasAnyPublishedContent' => $hasAnyPublishedContent,
        ]);
    }
}

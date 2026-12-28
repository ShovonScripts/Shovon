<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use App\ViewModels\ExperienceViewModel;
use Illuminate\Contracts\View\View;

class ExperienceController extends Controller
{
    public function __invoke(): View
    {
        $experiences = Experience::query()
            ->published()
            ->with([
                'responsibilities',
                'media',
                'projects' => fn ($q) => $q->published()->orderBy('sort_order')->orderByDesc('started_on'),
            ])
            ->orderBy('sort_order')
            ->orderByDesc('started_on')
            ->get()
            ->map(fn (Experience $experience) => ExperienceViewModel::fromModel($experience))
            ->all();

        return view('public.experience', [
            'experiences' => $experiences,
        ]);
    }
}

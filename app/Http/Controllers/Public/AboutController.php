<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Profile;
use App\ViewModels\AboutViewModel;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $profile = Profile::query()
            ->with([
                'media',
                'socialLinks' => fn ($query) => $query->where('is_visible', true)->orderBy('sort_order')->orderBy('id'),
            ])
            ->first();

        $educations = Education::query()
            ->with('media')
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('started_on')
            ->get();

        $certifications = Certification::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('issued_on')
            ->get();

        $achievements = Achievement::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('achieved_on')
            ->get();

        return view('public.about', AboutViewModel::build($profile, $educations, $certifications, $achievements));
    }
}

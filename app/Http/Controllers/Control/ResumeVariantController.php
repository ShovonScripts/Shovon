<?php

namespace App\Http\Controllers\Control;

use App\Enums\Visibility;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreResumeVariantRequest;
use App\Http\Requests\Control\UpdateResumeVariantRequest;
use App\Models\Achievement;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ResumeItem;
use App\Models\ResumeVariant;
use App\Models\Skill;
use App\Resume\ResumeSnapshotBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ResumeVariantController extends Controller
{
    public function index(Request $request): Response
    {
        $profile = Profile::query()->first();

        $items = ResumeVariant::query()
            ->withCount('items')
            ->orderBy('name')
            ->get()
            ->map(fn (ResumeVariant $variant): array => [
                'id' => $variant->id,
                'name' => $variant->name,
                'slug' => $variant->slug,
                'headline' => $variant->headline,
                'visibility' => $variant->visibility->value,
                'template' => $variant->template,
                'items_count' => $variant->items_count,
                'updated_at' => $variant->updated_at?->toDateString(),
            ])
            ->values()
            ->all();

        return Inertia::render('control/resume/Variants', [
            'hasProfile' => ! is_null($profile),
            'items' => $items,
            'templates' => ResumeVariant::TEMPLATES,
            'canDelete' => $request->user()?->can('delete-content') ?? false,
            'status' => session('status'),
        ]);
    }

    public function store(StoreResumeVariantRequest $request): RedirectResponse
    {
        $profile = Profile::query()->first();

        if (! $profile) {
            return back()->withErrors(['name' => 'Please create your profile in Identity → Profile first.']);
        }

        $validated = $request->validated();
        $slug = ! empty($validated['slug'])
            ? $validated['slug']
            : $this->uniqueSlug($validated['name']);

        $variant = ResumeVariant::query()->create([
            'profile_id' => $profile->id,
            'name' => $validated['name'],
            'slug' => $slug,
            'headline' => $validated['headline'] ?? null,
            'summary' => $validated['summary'] ?? null,
            'visibility' => $validated['visibility'] ?? Visibility::Private->value,
            'template' => $validated['template'] ?? 'ats-classic',
        ]);

        return redirect()
            ->route('control.resume-variants.edit', ['resumeVariant' => $variant->id])
            ->with('status', 'Resume variant created.');
    }

    public function edit(Request $request, ResumeVariant $resumeVariant): Response
    {
        $resumeVariant->load(['items.itemable']);

        $groupedItems = [];
        $nonPublicWarnings = 0;

        foreach (array_keys(ResumeVariant::SECTIONS) as $sectionKey) {
            $groupedItems[$sectionKey] = $resumeVariant->items
                ->where('section', $sectionKey)
                ->sortBy(['sort_order', 'id'])
                ->map(function (ResumeItem $item) use (&$nonPublicWarnings): array {
                    $isPublic = $item->isPubliclyVisible();
                    if (! $isPublic) {
                        $nonPublicWarnings++;
                    }

                    return [
                        'id' => $item->id,
                        'section' => $item->section,
                        'itemable_type' => $item->itemable_type,
                        'itemable_id' => $item->itemable_id,
                        'title' => $item->targetTitle(),
                        'override_text' => $item->override_text,
                        'sort_order' => $item->sort_order,
                        'is_publicly_visible' => $isPublic,
                    ];
                })
                ->values()
                ->all();
        }

        $candidates = [
            'skills' => Skill::query()
                ->orderBy('name')
                ->get()
                ->map(fn (Skill $s) => [
                    'id' => $s->id,
                    'label' => $s->name,
                    'is_publicly_visible' => $s->isPubliclyVisible(),
                ])->values()->all(),
            'experience' => Experience::query()
                ->orderByDesc('started_on')
                ->get()
                ->map(fn (Experience $e) => [
                    'id' => $e->id,
                    'label' => "{$e->title} — {$e->organization}",
                    'is_publicly_visible' => $e->isPubliclyVisible(),
                ])->values()->all(),
            'projects' => Project::query()
                ->orderByDesc('started_on')
                ->orderBy('title')
                ->get()
                ->map(fn (Project $p) => [
                    'id' => $p->id,
                    'label' => $p->title,
                    'is_publicly_visible' => $p->isPubliclyVisible(),
                ])->values()->all(),
            'education' => Education::query()
                ->orderByDesc('started_on')
                ->get()
                ->map(fn (Education $ed) => [
                    'id' => $ed->id,
                    'label' => "{$ed->qualification} — {$ed->institution}",
                    'is_publicly_visible' => $ed->isPubliclyVisible(),
                ])->values()->all(),
            'certifications' => Certification::query()
                ->orderByDesc('issued_on')
                ->get()
                ->map(fn (Certification $c) => [
                    'id' => $c->id,
                    'label' => $c->name,
                    'is_publicly_visible' => $c->isPubliclyVisible(),
                ])->values()->all(),
            'achievements' => Achievement::query()
                ->orderByDesc('achieved_on')
                ->get()
                ->map(fn (Achievement $a) => [
                    'id' => $a->id,
                    'label' => $a->title,
                    'is_publicly_visible' => $a->isPubliclyVisible(),
                ])->values()->all(),
        ];

        return Inertia::render('control/resume/VariantEdit', [
            'variant' => [
                'id' => $resumeVariant->id,
                'name' => $resumeVariant->name,
                'slug' => $resumeVariant->slug,
                'headline' => $resumeVariant->headline,
                'summary' => $resumeVariant->summary,
                'visibility' => $resumeVariant->visibility->value,
                'template' => $resumeVariant->template,
            ],
            'sections' => ResumeVariant::SECTIONS,
            'templates' => ResumeVariant::TEMPLATES,
            'groupedItems' => $groupedItems,
            'candidates' => $candidates,
            'nonPublicWarnings' => $nonPublicWarnings,
            'canDelete' => $request->user()?->can('delete-content') ?? false,
            'status' => session('status'),
        ]);
    }

    public function update(UpdateResumeVariantRequest $request, ResumeVariant $resumeVariant): RedirectResponse
    {
        $resumeVariant->update($request->validated());

        return back()->with('status', 'Resume variant updated.');
    }

    public function duplicate(ResumeVariant $resumeVariant): RedirectResponse
    {
        $copy = DB::transaction(function () use ($resumeVariant): ResumeVariant {
            $newName = "{$resumeVariant->name} (Copy)";

            $copy = ResumeVariant::query()->create([
                'profile_id' => $resumeVariant->profile_id,
                'name' => $newName,
                'slug' => $this->uniqueSlug($resumeVariant->slug.'-copy'),
                'headline' => $resumeVariant->headline,
                'summary' => $resumeVariant->summary,
                'visibility' => Visibility::Private->value,
                'template' => $resumeVariant->template,
            ]);

            foreach ($resumeVariant->items as $item) {
                $copy->items()->create([
                    'itemable_type' => $item->itemable_type,
                    'itemable_id' => $item->itemable_id,
                    'section' => $item->section,
                    'override_text' => $item->override_text,
                    'sort_order' => $item->sort_order,
                ]);
            }

            return $copy;
        });

        return redirect()
            ->route('control.resume-variants.edit', ['resumeVariant' => $copy->id])
            ->with('status', 'Resume variant duplicated.');
    }

    public function preview(ResumeVariant $resumeVariant, ResumeSnapshotBuilder $builder): HttpResponse
    {
        $snapshot = $builder->build($resumeVariant);

        return response()
            ->view('resume.ats-classic', [
                'snapshot' => $snapshot,
                'isPreview' => true,
                'forPdf' => false,
            ])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function destroy(ResumeVariant $resumeVariant): RedirectResponse
    {
        $resumeVariant->delete();

        return redirect()
            ->route('control.resume-variants.index')
            ->with('status', 'Resume variant deleted.');
    }

    private function uniqueSlug(string $source): string
    {
        $base = Str::slug($source) ?: 'resume-variant';
        $slug = $base;
        $counter = 2;

        while (ResumeVariant::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}

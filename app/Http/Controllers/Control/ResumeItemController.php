<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreResumeItemRequest;
use App\Models\ResumeItem;
use App\Models\ResumeVariant;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ResumeItemController extends Controller
{
    public function store(StoreResumeItemRequest $request, ResumeVariant $resumeVariant): RedirectResponse
    {
        $validated = $request->validated();
        $section = $validated['section'];
        $morphAlias = ResumeVariant::SECTION_TO_MORPH[$section];
        $modelClass = Relation::getMorphedModel($morphAlias);

        if (! $modelClass || ! $modelClass::query()->whereKey($validated['itemable_id'])->exists()) {
            return back()->withErrors(['itemable_id' => 'The selected record could not be found.']);
        }

        $exists = $resumeVariant->items()
            ->where('itemable_type', $morphAlias)
            ->where('itemable_id', $validated['itemable_id'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['itemable_id' => 'This item is already included in this variant.']);
        }

        $maxOrder = (int) $resumeVariant->items()->where('section', $section)->max('sort_order');

        $resumeVariant->items()->create([
            'itemable_type' => $morphAlias,
            'itemable_id' => $validated['itemable_id'],
            'section' => $section,
            'override_text' => $validated['override_text'] ?? null,
            'sort_order' => $maxOrder + 10,
        ]);

        return back()->with('status', 'Item added to resume variant.');
    }

    public function update(Request $request, ResumeVariant $resumeVariant, ResumeItem $resumeItem): RedirectResponse
    {
        abort_unless($resumeItem->resume_variant_id === $resumeVariant->id, 404);

        $validated = $request->validate([
            'override_text' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $resumeItem->update($validated);

        return back()->with('status', 'Resume item updated.');
    }

    public function reorder(Request $request, ResumeVariant $resumeVariant): RedirectResponse
    {
        $validated = $request->validate([
            'section' => ['required', 'string', Rule::in(array_keys(ResumeVariant::SECTIONS))],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'exists:resume_items,id'],
        ]);

        DB::transaction(function () use ($validated, $resumeVariant): void {
            foreach ($validated['ids'] as $index => $id) {
                $resumeVariant->items()
                    ->where('id', $id)
                    ->where('section', $validated['section'])
                    ->update(['sort_order' => ($index + 1) * 10]);
            }
        });

        return back()->with('status', 'Item order saved.');
    }

    public function destroy(ResumeVariant $resumeVariant, ResumeItem $resumeItem): RedirectResponse
    {
        abort_unless($resumeItem->resume_variant_id === $resumeVariant->id, 404);

        $resumeItem->delete();

        return back()->with('status', 'Item removed from resume variant.');
    }
}

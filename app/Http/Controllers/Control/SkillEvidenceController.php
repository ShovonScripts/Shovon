<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreSkillEvidenceRequest;
use App\Models\Skill;
use App\Models\SkillEvidence;
use Illuminate\Http\RedirectResponse;

class SkillEvidenceController extends Controller
{
    public function store(StoreSkillEvidenceRequest $request, Skill $skill): RedirectResponse
    {
        $data = $request->validated();

        $skill->evidences()->create([
            'evidenceable_type' => $data['evidenceable_type'],
            'evidenceable_id' => (int) $data['evidenceable_id'],
            'note' => filled($data['note'] ?? null) ? trim((string) $data['note']) : null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return back()->with('status', 'Evidence linked.');
    }

    public function destroy(Skill $skill, SkillEvidence $evidence): RedirectResponse
    {
        abort_unless((int) $evidence->skill_id === (int) $skill->id, 404);

        $evidence->delete();

        return back()->with('status', 'Evidence removed.');
    }
}

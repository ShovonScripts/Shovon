<?php

namespace App\Http\Requests\Control;

use App\Models\Skill;
use App\Models\SkillEvidence;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSkillEvidenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('manage-content');
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'evidenceable_type' => ['required', Rule::in(['project', 'creative_work', 'article', 'experience', 'certification', 'achievement'])],
            'evidenceable_id' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            /** @var Skill|null $skill */
            $skill = $this->route('skill');
            $type = (string) $this->input('evidenceable_type');
            $id = (int) $this->input('evidenceable_id');

            $modelClass = Relation::getMorphedModel($type);
            if (! $modelClass || ! $modelClass::query()->whereKey($id)->exists()) {
                $validator->errors()->add('evidenceable_id', 'Selected evidence item does not exist.');

                return;
            }

            if ($skill && SkillEvidence::query()
                ->where('skill_id', $skill->id)
                ->where('evidenceable_type', $type)
                ->where('evidenceable_id', $id)
                ->exists()) {
                $validator->errors()->add('evidenceable_id', 'This evidence item is already linked to the skill.');
            }
        });
    }
}

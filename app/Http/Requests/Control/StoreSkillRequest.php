<?php

namespace App\Http\Requests\Control;

use App\Enums\PublishStatus;
use App\Enums\SkillLevel;
use App\Enums\Visibility;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSkillRequest extends FormRequest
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
        $skillId = $this->route('skill')?->id;

        return [
            'skill_category_id' => ['required', 'integer', Rule::exists('skill_categories', 'id')],
            'name' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:170',
                'alpha_dash',
                Rule::unique('skills', 'slug')->ignore($skillId),
            ],
            'level' => ['nullable', Rule::enum(SkillLevel::class)],
            'started_on' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:4000'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'visibility' => ['required', Rule::enum(Visibility::class)],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'tool_ids' => ['nullable', 'array'],
            'tool_ids.*' => ['integer', Rule::exists('tools', 'id')],
        ];
    }
}

<?php

namespace App\Http\Requests\Control;

use App\Enums\Visibility;
use App\Models\ResumeVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreResumeVariantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-content') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9-]+$/', Rule::unique('resume_variants', 'slug')],
            'headline' => ['nullable', 'string', 'max:180'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'visibility' => ['sometimes', Rule::enum(Visibility::class)],
            'template' => ['sometimes', 'string', Rule::in(array_keys(ResumeVariant::TEMPLATES))],
        ];
    }
}

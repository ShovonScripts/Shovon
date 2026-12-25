<?php

namespace App\Http\Requests\Control;

use App\Enums\Visibility;
use App\Models\ResumeVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateResumeVariantRequest extends FormRequest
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
        $variant = $this->route('resumeVariant');
        $variantId = $variant instanceof ResumeVariant ? $variant->id : null;

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', 'regex:/^[a-z0-9-]+$/', Rule::unique('resume_variants', 'slug')->ignore($variantId)],
            'headline' => ['nullable', 'string', 'max:180'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'visibility' => ['required', Rule::enum(Visibility::class)],
            'template' => ['required', 'string', Rule::in(array_keys(ResumeVariant::TEMPLATES))],
        ];
    }
}

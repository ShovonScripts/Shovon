<?php

namespace App\Http\Requests\Control;

use App\Models\ResumeVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreResumeItemRequest extends FormRequest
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
            'section' => ['required', 'string', Rule::in(array_keys(ResumeVariant::SECTIONS))],
            'itemable_id' => ['required', 'integer', 'min:1'],
            'override_text' => ['nullable', 'string', 'max:3000'],
        ];
    }
}

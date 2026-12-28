<?php

namespace App\Http\Requests\Control;

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExperienceRequest extends FormRequest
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
            'organization' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string', 'max:80'],
            'industry' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'started_on' => ['required', 'date'],
            'ended_on' => ['nullable', 'date', 'after_or_equal:started_on'],
            'summary' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'visibility' => ['required', Rule::enum(Visibility::class)],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'responsibilities' => ['nullable', 'array'],
            'responsibilities.*.type' => ['required_with:responsibilities', Rule::in(['responsibility', 'outcome'])],
            'responsibilities.*.body' => ['required_with:responsibilities', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ];
    }
}

<?php

namespace App\Http\Requests\Control;

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEducationRequest extends FormRequest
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
            'institution' => ['required', 'string', 'max:255'],
            'qualification' => ['required', 'string', 'max:255'],
            'field' => ['nullable', 'string', 'max:255'],
            'started_on' => ['nullable', 'date'],
            'ended_on' => ['nullable', 'date', 'after_or_equal:started_on'],
            'result' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'visibility' => ['required', Rule::enum(Visibility::class)],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'mimetypes:image/jpeg,image/png,image/webp,image/avif', 'max:8192'],
            'logo_alt' => ['nullable', 'string', 'max:255'],
            'remove_logo' => ['nullable', 'boolean'],
            'campus' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'mimetypes:image/jpeg,image/png,image/webp,image/avif', 'max:8192'],
            'campus_alt' => ['nullable', 'string', 'max:255'],
            'remove_campus' => ['nullable', 'boolean'],
        ];
    }
}

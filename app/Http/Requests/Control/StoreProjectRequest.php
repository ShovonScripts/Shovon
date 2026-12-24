<?php

namespace App\Http\Requests\Control;

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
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
        $projectId = $this->route('project')?->id;

        return [
            'project_category_id' => ['required', 'integer', Rule::exists('project_categories', 'id')],
            'experience_id' => ['nullable', 'integer', Rule::exists('experiences', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'nullable',
                'string',
                'max:220',
                'alpha_dash',
                Rule::unique('projects', 'slug')->ignore($projectId),
            ],
            'outcome_line' => ['nullable', 'string', 'max:300'],
            'role' => ['nullable', 'string', 'max:150'],
            'problem' => ['nullable', 'string', 'max:8000'],
            'constraints' => ['nullable', 'string', 'max:8000'],
            'approach' => ['nullable', 'string', 'max:8000'],
            'contribution' => ['nullable', 'string', 'max:8000'],
            'result' => ['nullable', 'string', 'max:8000'],
            'retrospective' => ['nullable', 'string', 'max:8000'],
            'started_on' => ['nullable', 'date'],
            'ended_on' => ['nullable', 'date', 'after_or_equal:started_on'],
            'state' => ['required', Rule::in(['live', 'building', 'retired'])],
            'live_url' => ['nullable', 'url:http,https', 'max:500'],
            'repo_url' => ['nullable', 'url:http,https', 'max:500'],
            'permission_status' => ['required', Rule::enum(PermissionStatus::class)],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'visibility' => ['required', Rule::enum(Visibility::class)],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'tool_ids' => ['nullable', 'array'],
            'tool_ids.*' => ['integer', Rule::exists('tools', 'id')],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $status = (string) $this->input('status');
            $permissionValue = (string) $this->input('permission_status');

            $permission = PermissionStatus::tryFrom($permissionValue);
            if ($status === PublishStatus::Published->value && (! $permission || ! $permission->allowsPublishing())) {
                $validator->errors()->add(
                    'status',
                    'A project cannot be published while permission status is pending or denied.'
                );
            }
        });
    }
}

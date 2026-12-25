<?php

namespace App\Http\Requests\Control;

use App\Models\PageSection;
use App\Sections\SectionRegistry;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePageSectionRequest extends FormRequest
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
        /** @var SectionRegistry $registry */
        $registry = app(SectionRegistry::class);

        $rules = [
            'is_enabled' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'config' => ['sometimes', 'array'],
        ];

        $pageSection = $this->route('pageSection');
        if ($pageSection instanceof PageSection && $registry->has($pageSection->type)) {
            $section = $registry->get($pageSection->type);
            if ($section) {
                foreach ($section->rules() as $field => $fieldRules) {
                    $rules["config.{$field}"] = $fieldRules;
                }
            }
        }

        return $rules;
    }
}

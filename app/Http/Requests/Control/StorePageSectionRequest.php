<?php

namespace App\Http\Requests\Control;

use App\Sections\SectionRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageSectionRequest extends FormRequest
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
        $allowedKeys = array_keys($registry->all());

        $rules = [
            'type' => ['required', 'string', Rule::in($allowedKeys)],
            'is_enabled' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'config' => ['sometimes', 'array'],
        ];

        $type = $this->input('type');
        if (is_string($type) && $registry->has($type)) {
            $section = $registry->get($type);
            if ($section) {
                foreach ($section->rules() as $field => $fieldRules) {
                    $rules["config.{$field}"] = $fieldRules;
                }
            }
        }

        return $rules;
    }
}

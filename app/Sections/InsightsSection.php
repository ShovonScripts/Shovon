<?php

namespace App\Sections;

use App\Models\Profile;
use App\Sections\Contracts\SectionType;

class InsightsSection implements SectionType
{
    public function key(): string
    {
        return 'insights';
    }

    public function label(): string
    {
        return 'Latest insights';
    }

    public function description(): string
    {
        return 'Recent articles and research notes (hidden until articles are published in Phase 6).';
    }

    public function defaultConfig(): array
    {
        return [
            'eyebrow' => 'Writing',
            'title' => 'Latest insights',
            'limit' => 3,
        ];
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['nullable', 'string', 'max:120'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:6'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'eyebrow', 'label' => 'Eyebrow label', 'type' => 'text', 'placeholder' => 'Writing'],
            ['name' => 'title', 'label' => 'Heading', 'type' => 'text', 'placeholder' => 'Latest insights'],
            ['name' => 'limit', 'label' => 'Maximum entries', 'type' => 'number', 'min' => 1, 'max' => 6],
        ];
    }

    public function data(array $config, ?Profile $profile): array
    {
        return [
            'eyebrow' => $config['eyebrow'] ?? 'Writing',
            'title' => $config['title'] ?? 'Latest insights',
            'articles' => [],
        ];
    }
}

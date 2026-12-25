<?php

namespace App\Sections;

use App\Models\Profile;
use App\Sections\Contracts\SectionType;

class RichTextSection implements SectionType
{
    public function key(): string
    {
        return 'rich_text';
    }

    public function label(): string
    {
        return 'Editorial note';
    }

    public function description(): string
    {
        return 'A simple heading and text band for announcements or positioning notes.';
    }

    public function defaultConfig(): array
    {
        return [
            'eyebrow' => '',
            'title' => '',
            'body' => '',
        ];
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['nullable', 'string', 'max:120'],
            'body' => ['nullable', 'string', 'max:4000'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'eyebrow', 'label' => 'Eyebrow label', 'type' => 'text', 'placeholder' => 'Note'],
            ['name' => 'title', 'label' => 'Heading', 'type' => 'text', 'placeholder' => 'Section heading'],
            ['name' => 'body', 'label' => 'Body text', 'type' => 'textarea', 'placeholder' => 'Write a concise editorial note...'],
        ];
    }

    public function data(array $config, ?Profile $profile): array
    {
        return [
            'eyebrow' => (string) ($config['eyebrow'] ?? ''),
            'title' => (string) ($config['title'] ?? ''),
            'body' => (string) ($config['body'] ?? ''),
        ];
    }
}

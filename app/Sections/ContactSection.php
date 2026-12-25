<?php

namespace App\Sections;

use App\Models\Profile;
use App\Sections\Contracts\SectionType;

class ContactSection implements SectionType
{
    public function key(): string
    {
        return 'contact';
    }

    public function label(): string
    {
        return 'Contact';
    }

    public function description(): string
    {
        return 'Direct contact invitation using your public email and availability.';
    }

    public function defaultConfig(): array
    {
        return [
            'eyebrow' => 'Contact',
            'title' => 'Start a conversation',
            'body' => 'Open to relevant roles, architecture reviews, and product engineering conversations.',
        ];
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['nullable', 'string', 'max:120'],
            'body' => ['nullable', 'string', 'max:600'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'eyebrow', 'label' => 'Eyebrow label', 'type' => 'text', 'placeholder' => 'Contact'],
            ['name' => 'title', 'label' => 'Heading', 'type' => 'text', 'placeholder' => 'Start a conversation'],
            ['name' => 'body', 'label' => 'Short note', 'type' => 'textarea', 'placeholder' => 'Open to relevant roles...'],
        ];
    }

    public function data(array $config, ?Profile $profile): array
    {
        return [
            'eyebrow' => $config['eyebrow'] ?? 'Contact',
            'title' => $config['title'] ?? 'Start a conversation',
            'body' => $config['body'] ?? '',
            'public_email' => $profile?->public_email,
            'availability' => $profile?->availability,
            'city' => $profile?->city,
            'country' => $profile?->country,
        ];
    }
}

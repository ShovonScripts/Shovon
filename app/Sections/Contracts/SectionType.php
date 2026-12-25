<?php

namespace App\Sections\Contracts;

use App\Models\Profile;

interface SectionType
{
    public function key(): string;

    public function label(): string;

    public function description(): string;

    /**
     * @return array<string, mixed>
     */
    public function defaultConfig(): array;

    /**
     * Validation rules for the JSON config object.
     *
     * @return array<string, mixed>
     */
    public function rules(): array;

    /**
     * Metadata describing editable fields for the admin UI.
     *
     * @return array<int, array{name: string, label: string, type: string, placeholder?: string, min?: int, max?: int}>
     */
    public function fields(): array;

    /**
     * Compute view data for the matching Blade partial.
     *
     * @param  array<string, mixed>  $config
     * @return array<string, mixed>
     */
    public function data(array $config, ?Profile $profile): array;
}

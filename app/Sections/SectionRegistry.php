<?php

namespace App\Sections;

use App\Models\PageSection;
use App\Models\Profile;
use App\Sections\Contracts\SectionType;
use Illuminate\Support\Collection;

class SectionRegistry
{
    /**
     * @var array<string, SectionType>
     */
    private array $types = [];

    public function __construct()
    {
        $this->register(new HeroSection);
        $this->register(new OverviewSection);
        $this->register(new FeaturedProjectsSection);
        $this->register(new CompetenciesSection);
        $this->register(new ExperienceSection);
        $this->register(new AchievementsSection);
        $this->register(new InsightsSection);
        $this->register(new RichTextSection);
        $this->register(new ContactSection);
    }

    public function register(SectionType $section): void
    {
        $this->types[$section->key()] = $section;
    }

    public function get(string $key): ?SectionType
    {
        return $this->types[$key] ?? null;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->types);
    }

    /**
     * @return array<string, SectionType>
     */
    public function all(): array
    {
        return $this->types;
    }

    /**
     * Default homepage section order from docs/04-information-architecture.md.
     *
     * @return array<int, string>
     */
    public function defaultHomeOrder(): array
    {
        return [
            'hero',
            'overview',
            'featured_projects',
            'competencies',
            'experience',
            'achievements',
            'insights',
            'contact',
        ];
    }

    /**
     * Metadata list for admin UI dropdowns and configuration modals.
     *
     * @return array<int, array<string, mixed>>
     */
    public function catalog(): array
    {
        return array_values(array_map(fn (SectionType $section) => [
            'key' => $section->key(),
            'label' => $section->label(),
            'description' => $section->description(),
            'default_config' => $section->defaultConfig(),
            'fields' => $section->fields(),
        ], $this->types));
    }

    /**
     * Resolve enabled sections for rendering a page, falling back to default order
     * when no rows exist yet in page_sections.
     *
     * @return array<int, array{key: string, partial: string, config: array<string, mixed>, data: array<string, mixed>}>
     */
    public function resolveForPage(string $page, ?Profile $profile): array
    {
        /** @var Collection<int, PageSection> $rows */
        $rows = PageSection::query()
            ->where('page', $page)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($rows->isEmpty() && $page === 'home') {
            return collect($this->defaultHomeOrder())
                ->map(function (string $key) use ($profile): ?array {
                    $section = $this->get($key);
                    if (! $section) {
                        return null;
                    }
                    $config = $section->defaultConfig();

                    return [
                        'key' => $key,
                        'partial' => "public.sections.{$key}",
                        'config' => $config,
                        'data' => $section->data($config, $profile),
                    ];
                })
                ->filter()
                ->values()
                ->all();
        }

        return $rows
            ->filter(fn (PageSection $row) => $row->is_enabled && $this->has($row->type))
            ->map(function (PageSection $row) use ($profile): array {
                $section = $this->types[$row->type];
                $config = array_merge($section->defaultConfig(), $row->config ?? []);

                return [
                    'key' => $row->type,
                    'partial' => "public.sections.{$row->type}",
                    'config' => $config,
                    'data' => $section->data($config, $profile),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Create default page_sections rows for a page if none exist.
     *
     * @return Collection<int, PageSection>
     */
    public function initializeDefaults(string $page = 'home'): Collection
    {
        if (PageSection::query()->where('page', $page)->exists()) {
            return PageSection::query()->where('page', $page)->orderBy('sort_order')->orderBy('id')->get();
        }

        $created = collect();
        foreach ($this->defaultHomeOrder() as $index => $key) {
            $section = $this->get($key);
            if (! $section) {
                continue;
            }

            $created->push(PageSection::query()->create([
                'page' => $page,
                'type' => $key,
                'config' => $section->defaultConfig(),
                'is_enabled' => true,
                'sort_order' => ($index + 1) * 10,
            ]));
        }

        return $created;
    }
}

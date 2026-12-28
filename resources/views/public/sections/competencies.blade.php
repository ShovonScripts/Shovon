@if (! empty($data['categories']))
    @php
        $categories = array_values($data['categories']);
        $totalCategories = count($categories);
        $hasLead = ! empty($categories[0]['is_lead']);
        $secondaryCount = $hasLead ? $totalCategories - 1 : $totalCategories;

        $accentPalette = [
            ['dot' => 'bg-google-blue', 'soft' => 'bg-google-blue-soft', 'text' => 'text-accent-hover', 'hoverBorder' => 'hover:border-google-blue/45'],
            ['dot' => 'bg-google-green', 'soft' => 'bg-google-green-soft', 'text' => 'text-ink', 'hoverBorder' => 'hover:border-google-green/45'],
            ['dot' => 'bg-google-yellow', 'soft' => 'bg-google-yellow-soft', 'text' => 'text-ink', 'hoverBorder' => 'hover:border-google-yellow/55'],
            ['dot' => 'bg-google-red', 'soft' => 'bg-google-red-soft', 'text' => 'text-ink', 'hoverBorder' => 'hover:border-google-red/45'],
        ];
    @endphp

    <section class="border-b border-rule bg-paper-muted py-14 md:py-20">
        <div class="editorial-container">
            <div data-reveal>
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?? 'Capabilities'"
                    :title="$data['title'] ?? 'Competency pillars'"
                >
                    <x-slot:action>
                        <x-public.button variant="secondary" :href="route('expertise.index')">
                            Full expertise &rarr;
                        </x-public.button>
                    </x-slot:action>
                </x-public.section-header>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-12 md:gap-6">
                @foreach ($categories as $index => $category)
                    @php
                        $isLead = ! empty($category['is_lead']);
                        $accent = $accentPalette[$index % count($accentPalette)];
                        $skillCount = count($category['skills'] ?? []);
                        $categoryUrl = route('expertise.index', ['category' => $category['slug']]);

                        if ($isLead) {
                            $colClass = 'md:col-span-12 lg:col-span-12';
                        } elseif ($secondaryCount === 2) {
                            $colClass = 'md:col-span-6 lg:col-span-6';
                        } elseif ($secondaryCount === 1) {
                            $colClass = 'md:col-span-12 lg:col-span-12';
                        } elseif ($secondaryCount % 2 === 1 && $index === $totalCategories - 1) {
                            $colClass = 'md:col-span-12 lg:col-span-4';
                        } else {
                            $colClass = 'md:col-span-6 lg:col-span-4';
                        }
                    @endphp

                    <article
                        class="{{ $colClass }} google-card flex flex-col p-6 md:p-7 {{ $isLead ? 'bg-paper' : '' }}"
                        data-reveal
                        data-reveal-delay="{{ $isLead ? 0 : (($index - ($hasLead ? 1 : 0)) % 3) * 65 }}"
                    >
                        @if ($isLead)
                            <div class="flex flex-col gap-4 border-b border-rule pb-5 md:flex-row md:items-end md:justify-between">
                                <div class="max-w-2xl">
                                    <span class="mb-2.5 inline-flex items-center gap-1.5 rounded-full {{ $accent['soft'] }} px-3 py-0.5 font-sans text-xs font-semibold tracking-wide {{ $accent['text'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $accent['dot'] }}" aria-hidden="true"></span>
                                        Primary pillar
                                    </span>

                                    <h3 class="display-card font-display font-bold text-ink md:text-2xl">
                                        <a href="{{ $categoryUrl }}" class="transition-colors duration-200 hover:text-accent-hover">
                                            {{ $category['name'] }}
                                        </a>
                                    </h3>

                                    @if (! empty($category['description']))
                                        <p class="mt-2 font-sans text-sm leading-relaxed text-ink-muted md:text-[15px]">
                                            {{ $category['description'] }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex shrink-0 items-center gap-3">
                                    <span class="rounded-full border border-rule bg-paper-muted px-3 py-1 font-mono text-xs text-ink-muted">
                                        {{ $skillCount }} {{ \Illuminate\Support\Str::plural('skill', $skillCount) }}
                                    </span>
                                    <a
                                        href="{{ $categoryUrl }}"
                                        class="group/link inline-flex min-h-[36px] items-center gap-1.5 font-sans text-sm font-medium text-accent-hover transition-colors hover:text-accent"
                                    >
                                        Explore
                                        <span class="transition-transform duration-200 group-hover/link:translate-x-0.5" aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>

                            <ul class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($category['skills'] as $skill)
                                    <li>
                                        <a
                                            href="{{ $skill['url'] }}"
                                            class="group flex min-h-[52px] items-center justify-between gap-3 rounded-2xl border border-rule/80 bg-paper-muted/70 px-4 py-3 transition-all duration-200 hover:-translate-y-0.5 hover:bg-paper {{ $accent['hoverBorder'] }} hover:shadow-xs"
                                        >
                                            <span class="flex min-w-0 items-center gap-2.5">
                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $accent['dot'] }} opacity-75 transition-opacity group-hover:opacity-100" aria-hidden="true"></span>
                                                <span class="truncate font-sans text-sm font-medium text-ink transition-colors group-hover:text-accent-hover">
                                                    {{ $skill['name'] }}
                                                </span>
                                            </span>

                                            <span class="flex shrink-0 items-center gap-2">
                                                @if (! empty($skill['level_label']))
                                                    <span class="rounded-full bg-paper px-2.5 py-0.5 font-mono text-[11px] font-medium text-ink-muted ring-1 ring-rule/70">
                                                        {{ $skill['level_label'] }}
                                                    </span>
                                                @endif
                                                <span class="font-sans text-sm text-accent-hover opacity-0 -translate-x-1 transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100" aria-hidden="true">&rarr;</span>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="flex items-start justify-between gap-3 border-b border-rule/80 pb-4">
                                <div class="min-w-0">
                                    <div class="mb-2 flex items-center gap-2">
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full {{ $accent['soft'] }}" aria-hidden="true">
                                            <span class="h-2 w-2 rounded-full {{ $accent['dot'] }}"></span>
                                        </span>
                                        <span class="font-mono text-[11px] font-medium uppercase tracking-wider text-ink-muted">
                                            Pillar
                                        </span>
                                    </div>
                                    <h3 class="display-card font-display font-bold text-ink">
                                        <a href="{{ $categoryUrl }}" class="transition-colors duration-200 hover:text-accent-hover">
                                            {{ $category['name'] }}
                                        </a>
                                    </h3>
                                </div>
                            </div>

                            @if (! empty($category['description']))
                                <p class="mt-3 font-sans text-sm leading-relaxed text-ink-muted">
                                    {{ $category['description'] }}
                                </p>
                            @endif

                            <ul class="mt-4 space-y-1">
                                @foreach ($category['skills'] as $skill)
                                    <li>
                                        <a
                                            href="{{ $skill['url'] }}"
                                            class="group -mx-2.5 flex min-h-[44px] items-center justify-between gap-3 rounded-xl px-2.5 py-2 transition-colors duration-200 hover:bg-surface-tonal"
                                        >
                                            <span class="font-sans text-sm font-medium text-ink transition-colors group-hover:text-accent-hover">
                                                {{ $skill['name'] }}
                                            </span>
                                            <span class="flex shrink-0 items-center gap-2">
                                                @if (! empty($skill['level_label']))
                                                    <span class="rounded-full bg-paper-muted px-2.5 py-0.5 font-mono text-[11px] font-medium text-ink-muted">
                                                        {{ $skill['level_label'] }}
                                                    </span>
                                                @endif
                                                <span class="font-sans text-sm text-accent-hover opacity-0 -translate-x-1 transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100" aria-hidden="true">&rarr;</span>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="mt-auto flex items-center justify-between border-t border-rule/80 pt-4 text-xs">
                                <span class="font-mono text-ink-muted">
                                    {{ $skillCount }} {{ \Illuminate\Support\Str::plural('skill', $skillCount) }}
                                </span>
                                <a
                                    href="{{ $categoryUrl }}"
                                    class="group/link inline-flex min-h-[32px] items-center gap-1 font-sans text-xs font-semibold text-accent-hover transition-colors hover:text-accent"
                                >
                                    Explore pillar
                                    <span class="transition-transform duration-200 group-hover/link:translate-x-0.5" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

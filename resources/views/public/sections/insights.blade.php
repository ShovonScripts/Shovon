@if (! empty($data['articles']))
    <section class="border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div data-reveal>
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?? 'Writing'"
                    :title="$data['title'] ?? 'Latest insights'"
                >
                    <x-slot:action>
                        <x-public.button variant="secondary" :href="route('insights.index')">
                            All insights &rarr;
                        </x-public.button>
                    </x-slot:action>
                </x-public.section-header>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($data['articles'] as $index => $article)
                    <x-public.evidence-card
                        :type="$article['type_label']"
                        :meta="$article['published_at']"
                        :title="$article['title']"
                        :note="$article['excerpt']"
                        :href="$article['url']"
                        data-reveal-delay="{{ ($index % 3) * 70 }}"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endif

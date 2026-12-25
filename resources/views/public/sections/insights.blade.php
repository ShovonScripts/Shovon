@if (! empty($data['articles']))
    <section class="border-b border-rule bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                :eyebrow="$data['eyebrow'] ?? 'Writing'"
                :title="$data['title'] ?? 'Latest insights'"
            >
                <x-slot:action>
                    <x-public.button variant="text" :href="route('insights.index')">
                        All insights &rarr;
                    </x-public.button>
                </x-slot:action>
            </x-public.section-header>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($data['articles'] as $article)
                    <x-public.evidence-card
                        :type="$article['type_label']"
                        :meta="$article['published_at']"
                        :title="$article['title']"
                        :note="$article['excerpt']"
                        :href="$article['url']"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endif

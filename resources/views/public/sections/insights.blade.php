@if (! empty($data['articles']))
    <section class="border-b border-rule bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                :eyebrow="$data['eyebrow'] ?? 'Writing'"
                :title="$data['title'] ?? 'Latest insights'"
            />
        </div>
    </section>
@endif

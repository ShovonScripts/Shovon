@if (! empty($data['title']) || ! empty($data['body']))
    <section class="border-b border-rule bg-paper py-12 md:py-16">
        <div class="editorial-container">
            @if (! empty($data['title']))
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?: null"
                    :title="$data['title']"
                />
            @endif

            @if (! empty($data['body']))
                <div class="editorial-measure mt-6 whitespace-pre-line font-serif text-base leading-relaxed text-ink">
                    {{ $data['body'] }}
                </div>
            @endif
        </div>
    </section>
@endif

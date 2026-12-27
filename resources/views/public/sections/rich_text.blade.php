@if (! empty($data['title']) || ! empty($data['body']))
    <section class="border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container" data-reveal>
            @if (! empty($data['title']))
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?: null"
                    :title="$data['title']"
                />
            @endif

            @if (! empty($data['body']))
                <div class="editorial-measure mt-6 whitespace-pre-line font-sans text-base leading-relaxed text-ink-muted md:text-lg">
                    {{ $data['body'] }}
                </div>
            @endif
        </div>
    </section>
@endif

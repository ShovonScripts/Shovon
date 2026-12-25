@if (! empty($data['public_email']))
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                :eyebrow="$data['eyebrow'] ?? 'Contact'"
                :title="$data['title'] ?? 'Start a conversation'"
            />

            <div class="mt-6 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div class="editorial-measure">
                    @if (! empty($data['body']))
                        <p class="font-serif text-base leading-relaxed text-ink-muted">
                            {{ $data['body'] }}
                        </p>
                    @endif
                    @if (! empty($data['availability']) || ! empty($data['city']))
                        <p class="mt-3 font-mono text-xs text-ink-muted">
                            {{ implode(' · ', array_filter([$data['city'] ?? null, $data['country'] ?? null, $data['availability'] ?? null])) }}
                        </p>
                    @endif
                </div>

                <div class="flex shrink-0 flex-wrap gap-3">
                    <x-public.button variant="primary" :href="route('contact.show')">
                        Send a message
                    </x-public.button>
                    <x-public.button variant="secondary" :href="'mailto:'.$data['public_email']">
                        {{ $data['public_email'] }}
                    </x-public.button>
                </div>
            </div>
        </div>
    </section>
@endif

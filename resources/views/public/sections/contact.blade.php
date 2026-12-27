@if (! empty($data['public_email']))
    <section class="bg-paper py-14 md:py-20">
        <div class="editorial-container" data-reveal>
            <div class="google-hero-surface rounded-3xl border border-rule bg-paper-muted p-8 md:p-12">
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?? 'Contact'"
                    :title="$data['title'] ?? 'Start a conversation'"
                />

                <div class="mt-6 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                    <div class="editorial-measure">
                        @if (! empty($data['body']))
                            <p class="font-sans text-base leading-relaxed text-ink-muted md:text-lg">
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
                        <x-public.button variant="secondary" :href="'mailto:'.$data['public_email']" class="max-w-full break-all text-center">
                            {{ $data['public_email'] }}
                        </x-public.button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

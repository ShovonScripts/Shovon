@php
    $name = $profile['full_name'] ?? 'Johirul Islam Shovon';
@endphp

<x-public.layouts.app
    :title="'Contact — '.$name"
    description="Send a message regarding software engineering, digital systems, or product roles."
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                eyebrow="Contact"
                title="Start a conversation"
                subtitle="For hiring, systems architecture, or collaboration inquiries, send a message below."
                as="h1"
            />

            <div class="mt-10 grid grid-cols-1 gap-10 md:grid-cols-12">
                <div class="md:col-span-7">
                    @if (session('status'))
                        <div class="mb-6 border-2 border-ink bg-paper-muted p-4 font-serif text-base text-ink" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                        @csrf
                        <input type="hidden" name="form_loaded_at" value="{{ $formLoadedAt }}" />

                        {{-- Honeypot field (hidden from humans and assistive technology) --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" class="block font-sans text-xs font-semibold tracking-[0.1em] text-ink uppercase">
                                    Name *
                                </label>
                                <input
                                    id="contact-name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    autocomplete="name"
                                    required
                                    maxlength="120"
                                    class="mt-2 min-h-[44px] w-full border border-rule bg-paper px-3 font-serif text-base text-ink focus:border-accent focus:outline-none"
                                />
                                @error('name')
                                    <p class="mt-1 font-sans text-xs text-accent">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-email" class="block font-sans text-xs font-semibold tracking-[0.1em] text-ink uppercase">
                                    Email *
                                </label>
                                <input
                                    id="contact-email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                    maxlength="180"
                                    class="mt-2 min-h-[44px] w-full border border-rule bg-paper px-3 font-serif text-base text-ink focus:border-accent focus:outline-none"
                                />
                                @error('email')
                                    <p class="mt-1 font-sans text-xs text-accent">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="contact-company" class="block font-sans text-xs font-semibold tracking-[0.1em] text-ink uppercase">
                                    Company / Organization
                                </label>
                                <input
                                    id="contact-company"
                                    name="company"
                                    type="text"
                                    value="{{ old('company') }}"
                                    maxlength="120"
                                    class="mt-2 min-h-[44px] w-full border border-rule bg-paper px-3 font-serif text-base text-ink focus:border-accent focus:outline-none"
                                />
                                @error('company')
                                    <p class="mt-1 font-sans text-xs text-accent">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-subject" class="block font-sans text-xs font-semibold tracking-[0.1em] text-ink uppercase">
                                    Subject
                                </label>
                                <input
                                    id="contact-subject"
                                    name="subject"
                                    type="text"
                                    value="{{ old('subject') }}"
                                    maxlength="180"
                                    class="mt-2 min-h-[44px] w-full border border-rule bg-paper px-3 font-serif text-base text-ink focus:border-accent focus:outline-none"
                                />
                                @error('subject')
                                    <p class="mt-1 font-sans text-xs text-accent">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="contact-message" class="block font-sans text-xs font-semibold tracking-[0.1em] text-ink uppercase">
                                Message *
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="6"
                                required
                                maxlength="5000"
                                class="mt-2 w-full border border-rule bg-paper px-3 py-2.5 font-serif text-base text-ink focus:border-accent focus:outline-none"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 font-sans text-xs text-accent">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <x-public.button variant="primary" type="submit">Send message</x-public.button>
                        </div>

                        <p class="font-sans text-xs text-ink-muted">
                            Your message is stored privately for reply. Only a salted hash of the sender IP is recorded for rate limiting and spam protection.
                        </p>
                    </form>
                </div>

                <aside class="border-t border-rule pt-6 md:col-span-5 md:border-t-0 md:border-l md:pt-0 md:pl-8">
                    <h2 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                        Direct details
                    </h2>

                    <dl class="mt-4 space-y-4 font-serif text-base text-ink">
                        @if (! empty($profile['public_email']))
                            <div>
                                <dt class="font-sans text-xs font-semibold text-ink-muted uppercase">Email</dt>
                                <dd class="mt-1">
                                    <a
                                        href="mailto:{{ $profile['public_email'] }}"
                                        class="underline decoration-rule underline-offset-4 transition-colors duration-150 hover:text-accent hover:decoration-accent"
                                    >
                                        {{ $profile['public_email'] }}
                                    </a>
                                </dd>
                            </div>
                        @endif

                        @if (! empty($profile['location']))
                            <div>
                                <dt class="font-sans text-xs font-semibold text-ink-muted uppercase">Location</dt>
                                <dd class="mt-1">{{ $profile['location'] }}</dd>
                            </div>
                        @endif

                        @if (! empty($profile['availability']))
                            <div>
                                <dt class="font-sans text-xs font-semibold text-ink-muted uppercase">Availability</dt>
                                <dd class="mt-1">{{ $profile['availability'] }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if (! empty($profile['social_links']))
                        <div class="mt-8 border-t border-rule pt-6">
                            <h3 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                                Elsewhere
                            </h3>
                            <ul class="mt-3 space-y-2 font-sans text-sm">
                                @foreach ($profile['social_links'] as $link)
                                    <li>
                                        <a
                                            href="{{ $link['url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex min-h-[44px] items-center text-ink underline decoration-rule underline-offset-4 transition-colors duration-150 hover:text-accent hover:decoration-accent"
                                        >
                                            {{ ucfirst($link['platform']) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
</x-public.layouts.app>

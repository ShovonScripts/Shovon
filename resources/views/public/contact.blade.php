@php
    $name = $profile['full_name'] ?? 'Johirul Islam Shovon';
@endphp

<x-public.layouts.app
    :title="'Contact — '.$name"
    description="Send a message regarding software engineering, digital systems, or product roles."
>
    <section class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    eyebrow="Contact"
                    title="Start a conversation"
                    subtitle="For hiring, systems architecture, or collaboration inquiries, send a message below."
                    as="h1"
                />
            </div>

            <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="google-card p-6 md:col-span-7 md:p-8" data-reveal>
                    @if (session('status'))
                        <div class="mb-6 rounded-2xl border border-google-green/30 bg-google-green-soft p-4 font-sans text-sm font-medium text-ink" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (! ($contactEnabled ?? true))
                        <div class="rounded-2xl border border-rule bg-paper-muted p-5 font-sans text-sm text-ink-muted" role="status">
                            The contact form is currently paused. Please use the direct contact details on this page.
                        </div>
                    @else
                        <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                        @csrf
                        <input type="hidden" name="form_loaded_at" value="{{ $formLoadedAt }}" />

                        {{-- Honeypot field (hidden from humans and assistive technology) --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off" />
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" class="block font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                                    Name <span class="text-google-red" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="contact-name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    autocomplete="name"
                                    required
                                    maxlength="120"
                                    class="mt-2 min-h-[44px] w-full rounded-xl border border-rule bg-paper px-4 font-sans text-base text-ink transition-all duration-200 focus:border-accent focus:ring-4 focus:ring-accent/15 focus:outline-none"
                                />
                                @error('name')
                                    <p class="mt-1 font-sans text-xs font-medium text-google-red">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-email" class="block font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                                    Email <span class="text-google-red" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="contact-email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                    maxlength="180"
                                    class="mt-2 min-h-[44px] w-full rounded-xl border border-rule bg-paper px-4 font-sans text-base text-ink transition-all duration-200 focus:border-accent focus:ring-4 focus:ring-accent/15 focus:outline-none"
                                />
                                @error('email')
                                    <p class="mt-1 font-sans text-xs font-medium text-google-red">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-company" class="block font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                                    Company / Organization
                                </label>
                                <input
                                    id="contact-company"
                                    name="company"
                                    type="text"
                                    value="{{ old('company') }}"
                                    maxlength="120"
                                    class="mt-2 min-h-[44px] w-full rounded-xl border border-rule bg-paper px-4 font-sans text-base text-ink transition-all duration-200 focus:border-accent focus:ring-4 focus:ring-accent/15 focus:outline-none"
                                />
                                @error('company')
                                    <p class="mt-1 font-sans text-xs font-medium text-google-red">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-subject" class="block font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                                    Subject
                                </label>
                                <input
                                    id="contact-subject"
                                    name="subject"
                                    type="text"
                                    value="{{ old('subject') }}"
                                    maxlength="180"
                                    class="mt-2 min-h-[44px] w-full rounded-xl border border-rule bg-paper px-4 font-sans text-base text-ink transition-all duration-200 focus:border-accent focus:ring-4 focus:ring-accent/15 focus:outline-none"
                                />
                                @error('subject')
                                    <p class="mt-1 font-sans text-xs font-medium text-google-red">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="contact-message" class="block font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                                Message <span class="text-google-red" aria-hidden="true">*</span>
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="6"
                                required
                                maxlength="5000"
                                class="mt-2 w-full rounded-xl border border-rule bg-paper px-4 py-3 font-sans text-base text-ink transition-all duration-200 focus:border-accent focus:ring-4 focus:ring-accent/15 focus:outline-none"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 font-sans text-xs font-medium text-google-red">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <x-public.button variant="primary" type="submit">Send message</x-public.button>
                        </div>

                        <p class="font-sans text-xs leading-relaxed text-ink-muted">
                            Your message is stored privately for reply. Only a salted hash of the sender IP is recorded for rate limiting and spam protection.
                        </p>
                    </form>
                    @endif
                </div>

                <aside class="google-card h-fit p-6 md:col-span-5 md:p-8" data-reveal data-reveal-delay="80">
                    <h2 class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                        Direct details
                    </h2>

                    <dl class="mt-5 space-y-5 font-sans text-base text-ink">
                        @if (! empty($profile['public_email']))
                            <div>
                                <dt class="font-sans text-xs font-semibold text-ink-muted uppercase">Email</dt>
                                <dd class="mt-1">
                                    <a
                                        href="mailto:{{ $profile['public_email'] }}"
                                        class="font-medium text-accent-hover transition-colors hover:text-accent hover:underline"
                                    >
                                        {{ $profile['public_email'] }}
                                    </a>
                                </dd>
                            </div>
                        @endif

                        @if (! empty($profile['location']))
                            <div>
                                <dt class="font-sans text-xs font-semibold text-ink-muted uppercase">Location</dt>
                                <dd class="mt-1 font-medium">{{ $profile['location'] }}</dd>
                            </div>
                        @endif

                        @if (! empty($profile['availability']))
                            <div>
                                <dt class="font-sans text-xs font-semibold text-ink-muted uppercase">Availability</dt>
                                <dd class="mt-1">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-google-green-soft px-3 py-1 text-xs font-semibold text-ink">
                                        <span class="h-2 w-2 rounded-full bg-google-green" aria-hidden="true"></span>
                                        {{ $profile['availability'] }}
                                    </span>
                                </dd>
                            </div>
                        @endif
                    </dl>

                    @if (! empty($profile['social_links']))
                        <div class="mt-8 border-t border-rule pt-6">
                            <h3 class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                                Elsewhere
                            </h3>
                            <ul class="mt-3 flex flex-wrap gap-2 font-sans text-sm">
                                @foreach ($profile['social_links'] as $link)
                                    <li>
                                        <a
                                            href="{{ $link['url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full border border-rule bg-paper-muted px-4 font-medium text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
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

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
                            <x-public.form-field
                                id="contact-name"
                                name="name"
                                label="Name"
                                :value="old('name', '')"
                                autocomplete="name"
                                maxlength="120"
                                :required="true"
                                :error="$errors->first('name')"
                            />

                            <x-public.form-field
                                id="contact-email"
                                name="email"
                                type="email"
                                label="Email"
                                :value="old('email', '')"
                                autocomplete="email"
                                maxlength="180"
                                :required="true"
                                :error="$errors->first('email')"
                            />
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-public.form-field
                                id="contact-company"
                                name="company"
                                label="Company / Organization"
                                :value="old('company', '')"
                                maxlength="120"
                                :error="$errors->first('company')"
                            />

                            <x-public.form-field
                                id="contact-subject"
                                name="subject"
                                label="Subject"
                                :value="old('subject', '')"
                                maxlength="180"
                                :error="$errors->first('subject')"
                            />
                        </div>

                        <x-public.form-field
                            id="contact-message"
                            name="message"
                            type="textarea"
                            label="Message"
                            :rows="6"
                            :value="old('message', '')"
                            maxlength="5000"
                            :required="true"
                            :error="$errors->first('message')"
                        />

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
                                        class="inline-flex min-h-[44px] items-center font-medium text-accent-hover transition-colors hover:text-accent hover:underline"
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

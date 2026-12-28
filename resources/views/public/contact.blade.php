@php
    $name = $profile['full_name'] ?? 'Johirul Islam Shovon';
@endphp

<x-public.layouts.app
    :title="'Contact — '.$name"
    description="Send a message regarding software engineering, digital systems, or product roles."
>
    <section class="google-hero-surface border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    eyebrow="Contact"
                    title="Start a conversation"
                    subtitle="For hiring, systems architecture, or collaboration inquiries, send a message below."
                    as="h1"
                />
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-12 md:gap-8">
                <div class="google-card p-6 md:col-span-7 md:p-8" data-reveal>
                    @if (session('status'))
                        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-google-green/35 bg-google-green-soft p-4 font-sans text-sm font-medium text-ink" role="status">
                            <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-google-green text-paper" aria-hidden="true">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                                </svg>
                            </span>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if (! ($contactEnabled ?? true))
                        <div class="rounded-2xl border border-rule bg-paper-muted p-5 font-sans text-sm text-ink-muted" role="status">
                            The contact form is currently paused. Please use the direct contact details on this page.
                        </div>
                    @else
                        <div class="mb-6 border-b border-rule/80 pb-4">
                            <h2 class="font-display text-lg font-bold text-ink">Send a direct message</h2>
                            <p class="mt-1 font-sans text-xs text-ink-muted">Fields marked with * are required.</p>
                        </div>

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

                            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                                <x-public.button variant="primary" type="submit">Send message &rarr;</x-public.button>
                                <p class="font-sans text-[11px] leading-relaxed text-ink-muted">
                                    Private reply only &middot; IP hashed for spam protection.
                                </p>
                            </div>
                        </form>
                    @endif
                </div>

                <aside class="google-card h-fit p-6 md:col-span-5 md:p-8" data-reveal data-reveal-delay="75">
                    <div class="border-b border-rule/80 pb-4">
                        <h2 class="font-mono text-[11px] font-semibold tracking-wider text-ink-muted uppercase">
                            Direct details
                        </h2>
                    </div>

                    <dl class="mt-5 space-y-4 font-sans text-sm text-ink">
                        @if (! empty($profile['public_email']))
                            <div class="flex items-start gap-3.5 rounded-2xl border border-rule/70 bg-paper-muted/70 p-4">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-google-blue-soft text-accent" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <dt class="font-mono text-[11px] font-semibold text-ink-muted uppercase">Email</dt>
                                    <dd class="mt-0.5">
                                        <a
                                            href="mailto:{{ $profile['public_email'] }}"
                                            class="break-all font-medium text-accent-hover transition-colors hover:text-accent hover:underline"
                                        >
                                            {{ $profile['public_email'] }}
                                        </a>
                                    </dd>
                                </div>
                            </div>
                        @endif

                        @if (! empty($profile['location']))
                            <div class="flex items-start gap-3.5 rounded-2xl border border-rule/70 bg-paper-muted/70 p-4">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-google-red-soft text-google-red" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-4.35 7-11a7 7 0 1 0-14 0c0 6.65 7 11 7 11Z" />
                                        <circle cx="12" cy="10" r="2.5" />
                                    </svg>
                                </span>
                                <div>
                                    <dt class="font-mono text-[11px] font-semibold text-ink-muted uppercase">Location</dt>
                                    <dd class="mt-0.5 font-medium">{{ $profile['location'] }}</dd>
                                </div>
                            </div>
                        @endif

                        @if (! empty($profile['availability']))
                            <div class="flex items-start gap-3.5 rounded-2xl border border-rule/70 bg-paper-muted/70 p-4">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-google-green-soft text-google-green" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                                    </svg>
                                </span>
                                <div>
                                    <dt class="font-mono text-[11px] font-semibold text-ink-muted uppercase">Availability</dt>
                                    <dd class="mt-1">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-google-green-soft px-3 py-0.5 text-xs font-semibold text-ink">
                                            <span class="h-1.5 w-1.5 rounded-full bg-google-green" aria-hidden="true"></span>
                                            {{ $profile['availability'] }}
                                        </span>
                                    </dd>
                                </div>
                            </div>
                        @endif
                    </dl>

                    @if (! empty($profile['social_links']))
                        <div class="mt-7 border-t border-rule/80 pt-5">
                            <h3 class="font-mono text-[11px] font-semibold tracking-wider text-ink-muted uppercase">
                                Elsewhere
                            </h3>
                            <ul class="mt-3 flex flex-wrap gap-2 font-sans text-sm">
                                @foreach ($profile['social_links'] as $link)
                                    <li>
                                        <a
                                            href="{{ $link['url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="google-pill-interactive inline-flex min-h-[40px] items-center gap-1.5 rounded-full border border-rule bg-paper-muted px-4 font-medium text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
                                        >
                                            <span>{{ ucfirst($link['platform']) }}</span>
                                            <span class="text-xs text-ink-muted" aria-hidden="true">&nearr;</span>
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

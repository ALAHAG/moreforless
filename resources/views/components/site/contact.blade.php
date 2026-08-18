@php
    $email = setting('contact.email');
    $phone = setting('contact.phone');
@endphp

<section id="contact" class="bg-cream py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-12 lg:grid-cols-2">
            <x-reveal>
                <p class="eyebrow">{{ setting('contact_section.eyebrow') }}</p>
                <h2 class="mt-3 text-4xl font-bold sm:text-5xl">{{ setting('contact_section.heading') }}</h2>
                <p class="mt-4 max-w-md text-base leading-relaxed text-muted-foreground">
                    {{ setting('contact_section.intro') }}
                </p>

                <ul class="mt-9 space-y-4">
                    @if ($email)
                        <li>
                            <a href="mailto:{{ $email }}"
                               class="flex items-center gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft transition-colors hover:border-primary/40">
                                <x-lucide-mail class="size-5 text-primary" stroke-width="1.5" />
                                <span class="text-sm font-medium">{{ $email }}</span>
                            </a>
                        </li>
                    @endif

                    @if ($phone)
                        <li>
                            <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}"
                               class="flex items-center gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft transition-colors hover:border-primary/40">
                                <x-lucide-phone class="size-5 text-primary" stroke-width="1.5" />
                                <span class="text-sm font-medium">{{ $phone }}</span>
                            </a>
                        </li>
                    @endif

                    @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram'] as $key => $label)
                        @if (setting("social.$key"))
                            <li>
                                <a href="{{ setting("social.$key") }}"
                                   target="_blank"
                                   rel="noreferrer noopener"
                                   class="flex items-center gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft transition-colors hover:border-primary/40">
                                    <x-dynamic-component :component="'lucide-'.$key" class="size-5 text-primary" stroke-width="1.5" />
                                    <span class="text-sm font-medium">{{ $label }}</span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                    @php($mapUrl = setting('contact.map_url'))
                    <li>
                        @if ($mapUrl)
                            <a href="{{ $mapUrl }}"
                               target="_blank"
                               rel="noreferrer noopener"
                               class="flex items-center gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft transition-colors hover:border-primary/40">
                                <x-lucide-map-pin class="size-5 shrink-0 text-primary" stroke-width="1.5" />
                                <span class="text-sm font-medium">{{ setting('contact.location') }}</span>
                            </a>
                        @else
                            <div class="flex items-center gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft">
                                <x-lucide-map-pin class="size-5 shrink-0 text-primary" stroke-width="1.5" />
                                <span class="text-sm font-medium">{{ setting('contact.location') }}</span>
                            </div>
                        @endif
                    </li>
                </ul>
            </x-reveal>

            <x-reveal :delay="120">
                <form method="POST"
                      action="{{ route('contact.store') }}"
                      x-data="{ sending: false }"
                      x-on:submit="sending = true"
                      class="rounded-3xl border border-border bg-card p-7 shadow-card sm:p-9">
                    @csrf

                    {{-- Honeypot: real people never see or fill this. Inline style
                         rather than a utility so it never depends on an ancestor's
                         positioning context. --}}
                    <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="space-y-5">
                        <div class="space-y-2">
                            <label for="name" class="text-sm font-medium leading-none">Name</label>
                            <input id="name" name="name" required placeholder="Your name"
                                   value="{{ old('name') }}"
                                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                                   class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                            @error('name')
                                <p id="name-error" class="text-xs text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="email" class="text-sm font-medium leading-none">Email</label>
                            <input id="email" name="email" type="email" required placeholder="you@example.com"
                                   value="{{ old('email') }}"
                                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                   class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                            @error('email')
                                <p id="email-error" class="text-xs text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="message" class="text-sm font-medium leading-none">Message</label>
                            <textarea id="message" name="message" required rows="5" placeholder="How can we help?"
                                      @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                                      class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">{{ old('message') }}</textarea>
                            @error('message')
                                <p id="message-error" class="text-xs text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-ui.button type="submit" variant="hero" size="xl" class="w-full"
                                     x-bind:disabled="sending">
                            <span x-show="!sending">Send Message</span>
                            <span x-show="sending" x-cloak>Sending...</span>
                        </x-ui.button>
                    </div>
                </form>
            </x-reveal>
        </div>
    </div>
</section>

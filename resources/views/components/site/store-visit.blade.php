@php
    $location = setting('contact.location');
    $mapUrl = setting('contact.map_url');
    $hours = setting('store.hours');
@endphp

@if (setting('store.enabled', true))
    {{-- Sits directly under the hero. Uses the brand primary as a full-bleed
         band: the sections either side are white and cream, so this reads as
         the page's single strongest call to action without inventing a colour
         outside the existing tokens. --}}
    <section id="visit" class="bg-primary text-primary-foreground">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8 sm:py-16">
            <div class="grid items-center gap-10 lg:grid-cols-[1.2fr_1fr]">
                <x-reveal>
                    @if (setting('store.eyebrow', 'Visit us in store'))
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-primary-foreground/80">
                            {{ setting('store.eyebrow', 'Visit us in store') }}
                        </p>
                    @endif

                    <h2 class="mt-3 text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">
                        {{ setting('store.heading', 'More Value. Less Spend.') }}
                    </h2>

                    @if (setting('store.body', 'Our best offers are in store. Come and see the full range at our stall.'))
                        <p class="mt-4 max-w-xl text-base leading-relaxed text-primary-foreground/90">
                            {{ setting('store.body', 'Our best offers are in store. Come and see the full range at our stall.') }}
                        </p>
                    @endif
                </x-reveal>

                <x-reveal :delay="120">
                    <div class="rounded-3xl border border-primary-foreground/25 bg-primary-foreground/10 p-7 backdrop-blur-sm">
                        <div class="flex items-start gap-4">
                            <x-lucide-map-pin class="mt-0.5 size-6 shrink-0" stroke-width="1.5" />
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-wider text-primary-foreground/80">
                                    Find us
                                </p>
                                <p class="mt-2 text-base font-medium leading-relaxed">
                                    {{ $location }}
                                </p>

                                @if ($hours)
                                    <p class="mt-3 flex items-center gap-2 text-sm text-primary-foreground/85">
                                        <x-lucide-clock class="size-4 shrink-0" stroke-width="1.5" />
                                        {{ $hours }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if ($mapUrl)
                            <x-ui.button variant="onImage" size="xl" class="mt-6 w-full"
                                         :href="$mapUrl"
                                         target="_blank" rel="noreferrer noopener">
                                {{ setting('store.cta_label', 'Get directions') }}
                                <x-lucide-arrow-right class="size-4" />
                            </x-ui.button>
                        @endif
                    </div>
                </x-reveal>
            </div>
        </div>
    </section>
@endif

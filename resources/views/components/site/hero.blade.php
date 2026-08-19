@props(['slides'])

@php
    $slides = $slides ?? collect();
    $mobileSlides = $slides->filter->hasMobileImage()->values();
    $hasDesktopSlider = $slides->isNotEmpty();
    $hasMobileSlider = $mobileSlides->isNotEmpty();
@endphp

<section id="home" class="relative isolate w-full overflow-hidden bg-secondary pt-20 lg:pt-28">

    {{-- The page's single h1. It lives here rather than on a slide because the
         hero renders up to three variants (desktop slider, mobile slider,
         fallback block) that are only separated by CSS — putting the h1 on a
         slide produced four h1s and made the page's main heading change
         whenever slides were reordered. --}}
    <h1 class="sr-only">{{ setting('site.name') }} — {{ setting('site.tagline') }}</h1>

    {{-- Tablet / desktop: slider of every published slide. --}}
    @if ($hasDesktopSlider)
        <div class="hidden md:block">
            <x-site.hero-slider :slides="$slides" variant="desktop" />

            {{-- Buttons sit BELOW the artwork, as in the original design. The
                 banner is a light, self-contained composition, so overlaying
                 text would both duplicate its wording and require the dark
                 veil-ink scrim, which would wash the artwork out. --}}
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 pb-14 pt-8 sm:flex-row sm:px-8">
                <x-ui.button variant="hero" size="xl" :href="setting('hero.cta_primary_url')">
                    {{ setting('hero.cta_primary_label') }}
                </x-ui.button>
                <x-ui.button variant="quiet" size="xl" :href="setting('hero.cta_secondary_url')">
                    {{ setting('hero.cta_secondary_label') }}
                </x-ui.button>
            </div>
        </div>
    @endif

    {{-- Mobile: slider only when slides carry a portrait-friendly image. --}}
    @if ($hasMobileSlider)
        <div class="md:hidden">
            <x-site.hero-slider :slides="$mobileSlides" variant="mobile" />
        </div>
    @endif

    {{-- Fallback: logo + headline. Shown on mobile when no slide has a mobile
         image, and at every size when there are no published slides at all. --}}
    <div @class([
        'mx-auto max-w-7xl px-5 pb-14 pt-10',
        'md:hidden' => $hasDesktopSlider,
        'hidden' => $hasMobileSlider,
    ])>
        <x-site.logo class="w-56 max-w-full text-4xl" />

        <h2 class="mt-6 text-4xl font-bold leading-[1.05] sm:text-5xl">
            <span class="text-primary">{{ setting('hero.headline_primary') }}</span>
            <br>
            {{ setting('hero.headline_secondary') }}
        </h2>

        <p class="mt-4 text-base leading-relaxed text-muted-foreground">
            {{ setting('hero.intro') }}
        </p>

        <div class="mt-8 flex flex-col gap-3">
            <x-ui.button variant="hero" size="xl" class="w-full" :href="setting('hero.cta_primary_url')">
                {{ setting('hero.cta_primary_label') }}
            </x-ui.button>
            <x-ui.button variant="quiet" size="xl" class="w-full" :href="setting('hero.cta_secondary_url')">
                {{ setting('hero.cta_secondary_label') }}
            </x-ui.button>
        </div>

        <p class="mt-8 text-xs font-semibold uppercase tracking-[0.28em] text-muted-foreground">
            {{ setting('hero.strip') }}
        </p>
    </div>
</section>

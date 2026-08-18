@props([
    'slides',
    'variant' => 'desktop',
])

@php
    $count = $slides->count();
    $isDesktop = $variant === 'desktop';
    // Wide artwork on desktop, portrait crop on mobile.
    $aspect = $isDesktop ? 'aspect-[1919/730]' : 'aspect-[4/5]';
    // Intrinsic dimensions matching the aspect container, so the browser knows
    // the ratio before the image arrives.
    [$imgW, $imgH] = $isDesktop ? [1919, 730] : [1080, 1350];
@endphp

<div x-data="heroSlider({{ $count }})"
     x-on:mouseenter="pause()"
     x-on:mouseleave="resume()"
     x-on:focusin="pause()"
     x-on:focusout="resume()"
     x-on:touchstart.passive="onTouchStart($event)"
     x-on:touchend.passive="onTouchEnd($event)"
     x-on:keydown.left.prevent="goTo(current - 1)"
     x-on:keydown.right.prevent="goTo(current + 1)"
     tabindex="0"
     role="region"
     aria-roledescription="carousel"
     aria-label="{{ setting('site.name') }} highlights"
     class="relative focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">

    <div class="relative {{ $aspect }} w-full overflow-hidden">
        @foreach ($slides as $index => $slide)
            @php
                $src = $isDesktop ? $slide->imageUrl() : ($slide->mobileImageUrl() ?? $slide->imageUrl());
                $isFirst = $index === 0;
            @endphp

            <div @if ($count > 1) x-show="isActive({{ $index }})"
                 x-transition:enter="transition-opacity ease-out duration-700"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-500"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0" @endif
                 class="absolute inset-0"
                 role="group"
                 aria-roledescription="slide"
                 aria-label="Slide {{ $index + 1 }} of {{ $count }}">

                <img src="{{ $src }}"
                     alt="{{ $slide->alt }}"
                     width="{{ $imgW }}"
                     height="{{ $imgH }}"
                     @if ($isFirst) fetchpriority="high" loading="eager" @else loading="lazy" @endif
                     class="h-full w-full object-cover">

                @if ($slide->headline || $slide->cta_label)
                    <div class="veil-ink absolute inset-0" aria-hidden="true"></div>

                    <div class="absolute inset-0 flex items-end sm:items-center">
                        <div class="mx-auto w-full max-w-7xl px-5 pb-10 sm:px-8 sm:pb-0">
                            <div class="max-w-xl">
                                @if ($slide->headline)
                                    {{-- h2, not h1: slides are duplicated across the
                                         desktop and mobile sliders, and the page's
                                         single h1 lives in the page template. --}}
                                    <h2 class="text-3xl font-bold leading-[1.05] text-ink-foreground sm:text-5xl lg:text-6xl">
                                        {{ $slide->headline }}
                                    </h2>
                                @endif

                                @if ($slide->subheadline)
                                    <p class="mt-4 max-w-lg text-sm leading-relaxed text-ink-foreground/85 sm:text-base">
                                        {{ $slide->subheadline }}
                                    </p>
                                @endif

                                @if ($slide->cta_label || $slide->cta2_label)
                                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                                        @if ($slide->cta_label && $slide->cta_url)
                                            <x-ui.button variant="hero" size="xl" :href="$slide->cta_url">
                                                {{ $slide->cta_label }}
                                            </x-ui.button>
                                        @endif

                                        @if ($slide->cta2_label && $slide->cta2_url)
                                            <x-ui.button variant="onImage" size="xl" :href="$slide->cta2_url">
                                                {{ $slide->cta2_label }}
                                            </x-ui.button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    @if ($count > 1)
        {{-- Arrows: pointer/desktop affordance only; dots and swipe cover the rest. --}}
        <button type="button"
                x-on:click="goTo(current - 1)"
                aria-label="Previous slide"
                class="absolute left-4 top-1/2 hidden size-11 -translate-y-1/2 items-center justify-center rounded-full border border-ink-foreground/50 bg-ink-foreground/10 text-ink-foreground backdrop-blur-sm transition-colors hover:bg-ink-foreground/25 md:flex">
            <x-lucide-chevron-left class="size-5" stroke-width="1.5" />
        </button>

        <button type="button"
                x-on:click="goTo(current + 1)"
                aria-label="Next slide"
                class="absolute right-4 top-1/2 hidden size-11 -translate-y-1/2 items-center justify-center rounded-full border border-ink-foreground/50 bg-ink-foreground/10 text-ink-foreground backdrop-blur-sm transition-colors hover:bg-ink-foreground/25 md:flex">
            <x-lucide-chevron-right class="size-5" stroke-width="1.5" />
        </button>

        <div class="absolute inset-x-0 bottom-4 flex justify-center gap-2">
            @foreach ($slides as $index => $slide)
                <button type="button"
                        x-on:click="goTo({{ $index }})"
                        x-bind:class="isActive({{ $index }}) ? 'w-7 bg-ink-foreground' : 'w-2.5 bg-ink-foreground/50 hover:bg-ink-foreground/75'"
                        x-bind:aria-current="isActive({{ $index }})"
                        aria-label="Go to slide {{ $index + 1 }}"
                        class="h-2.5 rounded-full transition-all duration-300"></button>
            @endforeach
        </div>

        <p class="sr-only" aria-live="polite" x-text="`Slide ${current + 1} of {{ $count }}`"></p>
    @endif
</div>

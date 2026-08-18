@php
    $image = setting('statement.image');
@endphp

<section class="relative isolate overflow-hidden">
    @if ($image)
        <img src="{{ Storage::disk('public')->url($image) }}"
             alt="{{ setting('statement.image_alt') }}"
             loading="lazy"
             width="1920"
             height="900"
             class="absolute inset-0 h-full w-full object-cover">
    @endif

    <div class="absolute inset-0"
         aria-hidden="true"
         style="background-color: color-mix(in oklab, var(--ink) 74%, transparent);"></div>

    <div class="relative mx-auto max-w-4xl px-5 py-24 text-center sm:px-8 sm:py-32">
        <x-reveal>
            <h2 class="text-4xl font-bold leading-tight text-ink-foreground sm:text-5xl">
                {{ setting('statement.heading') }}
            </h2>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-ink-foreground/85 sm:text-lg">
                {{ setting('statement.body') }}
            </p>
            <p class="mt-8 text-xs font-semibold uppercase tracking-[0.28em] text-ink-foreground/80">
                {{ setting('statement.footnote') }}
            </p>
        </x-reveal>
    </div>
</section>

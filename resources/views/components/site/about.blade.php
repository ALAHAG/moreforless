<section id="about" class="surface-warm py-20 sm:py-28">
    <div class="mx-auto max-w-4xl px-5 text-center sm:px-8">
        <x-reveal>
            <p class="eyebrow">{{ setting('about.eyebrow') }}</p>
            <h2 class="mt-3 text-4xl font-bold sm:text-5xl">{{ setting('about.heading') }}</h2>

            <div class="mx-auto mt-6 max-w-2xl space-y-4 text-base leading-relaxed text-muted-foreground">
                @foreach (setting('about.paragraphs', []) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <p class="mt-9 inline-block rounded-full bg-card px-7 py-4 text-sm font-semibold text-primary shadow-soft sm:text-base">
                {{ setting('about.badge') }}
            </p>
        </x-reveal>
    </div>
</section>

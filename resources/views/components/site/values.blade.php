@php
    $cards = setting('values.cards', []);
@endphp

<section class="surface-warm py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <x-reveal class="max-w-2xl">
            <p class="eyebrow">{{ setting('values.eyebrow') }}</p>
            <h2 class="mt-3 text-4xl font-bold sm:text-5xl">{{ setting('values.heading') }}</h2>
        </x-reveal>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($cards as $index => $card)
                <x-reveal :delay="$index * 90">
                    <x-site.feature-card
                        :icon="$card['icon'] ?? 'sparkles'"
                        :title="$card['title'] ?? ''"
                        :description="$card['description'] ?? ''" />
                </x-reveal>
            @endforeach
        </div>
    </div>
</section>

@props(['category'])

<section id="{{ $category->slug }}" class="{{ $category->muted ? 'bg-cream ' : '' }}py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <x-reveal :class="$category->reverse ? 'lg:order-2' : ''">
                <div class="overflow-hidden rounded-3xl shadow-card">
                    @if ($category->imageUrl())
                        <img src="{{ $category->imageUrl() }}"
                             alt="{{ $category->image_alt }}"
                             loading="lazy"
                             width="1024"
                             height="1280"
                             class="aspect-[4/3] w-full object-cover lg:aspect-[4/4.4]">
                    @else
                        <div class="aspect-[4/3] w-full bg-sand lg:aspect-[4/4.4]" aria-hidden="true"></div>
                    @endif
                </div>
            </x-reveal>

            <x-reveal :delay="120">
                <p class="eyebrow">{{ $category->eyebrowText() }}</p>
                <h2 class="mt-3 text-4xl font-bold sm:text-5xl">{{ $category->headingText() }}</h2>
                <p class="mt-4 max-w-lg text-base leading-relaxed text-muted-foreground">{{ $category->intro }}</p>

                <ul class="mt-8 grid gap-4 sm:grid-cols-3">
                    @foreach ($category->highlight_cards ?? [] as $card)
                        <li class="rounded-2xl border border-border bg-card p-5 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-card">
                            <h3 class="text-base font-semibold text-foreground">{{ $card['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ $card['description'] }}</p>
                        </li>
                    @endforeach
                </ul>

                <x-ui.button variant="quiet" size="pill" class="mt-8" :href="route('category', $category->slug)">
                    Browse {{ $category->name }}
                    <x-lucide-arrow-right class="size-4" />
                </x-ui.button>
            </x-reveal>
        </div>
    </div>
</section>

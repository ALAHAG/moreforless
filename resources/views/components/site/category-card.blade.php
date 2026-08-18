@props(['category'])

<article class="group relative overflow-hidden rounded-3xl bg-card shadow-card transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift">
    <div class="relative aspect-[4/5] overflow-hidden">
        @if ($category->imageUrl())
            <img src="{{ $category->imageUrl() }}"
                 alt="{{ $category->image_alt }}"
                 loading="lazy"
                 width="1024"
                 height="1280"
                 class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
        @else
            <div class="h-full w-full bg-sand" aria-hidden="true"></div>
        @endif

        <div class="veil-ink absolute inset-0" aria-hidden="true"></div>
        <h3 class="absolute bottom-5 left-6 text-3xl font-bold text-ink-foreground">{{ $category->name }}</h3>
    </div>

    <div class="p-6">
        <p class="text-sm leading-relaxed text-muted-foreground">{{ $category->card_description }}</p>

        <x-ui.button variant="quiet" size="pill" class="mt-5" :href="route('category', $category->slug)">
            Explore {{ $category->name }}
            <x-lucide-arrow-right class="size-4" />
        </x-ui.button>
    </div>
</article>

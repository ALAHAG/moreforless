@props(['product'])

{{-- Built from the CategoryCard / FeatureCard idiom so the grid reads as part
     of the same system: rounded-3xl, soft shadow, hover lift. --}}
<article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-border bg-card shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:border-primary/40 hover:shadow-card">
    <div class="relative aspect-[4/5] overflow-hidden">
        @if ($product->imageUrl())
            <img src="{{ $product->imageUrl() }}"
                 alt="{{ $product->image_alt ?: $product->name }}"
                 loading="lazy"
                 width="1024"
                 height="1280"
                 class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
        @else
            <div class="flex h-full w-full items-center justify-center bg-sand" aria-hidden="true">
                <x-lucide-shopping-bag class="size-10 text-muted-foreground/40" stroke-width="1.25" />
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-start justify-between gap-4">
            <h3 class="text-base font-semibold leading-snug text-foreground">{{ $product->name }}</h3>

            @if ($product->formattedPrice())
                <p class="shrink-0 text-base font-bold text-primary">{{ $product->formattedPrice() }}</p>
            @endif
        </div>

        @if ($product->description)
            <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ $product->description }}</p>
        @endif
    </div>
</article>

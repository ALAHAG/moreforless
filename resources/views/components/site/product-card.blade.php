@props(['product'])

@php
    $range = $product->priceRange();
    $showFrom = $product->hasPriceRange();
    $priceLabel = $showFrom && $range
        ? 'from '.\App\Models\Product::money($range[0])
        : $product->formattedPrice();
@endphp

{{-- Built from the CategoryCard / FeatureCard idiom so the grid reads as part
     of the same system: rounded-3xl, soft shadow, hover lift.

     The whole card is one link. The "View details" affordance is a styled span,
     not a nested button — an interactive element inside a link is invalid and
     confuses screen readers. --}}
<article class="group h-full">
    <a href="{{ route('product', [$product->category->slug, $product->slug]) }}"
       class="flex h-full flex-col overflow-hidden rounded-3xl border border-border bg-card shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:border-primary/40 hover:shadow-card focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">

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

            @if ($product->discountBadge())
                <span class="absolute left-4 top-4 rounded-full bg-primary px-3 py-1.5 text-xs font-semibold text-primary-foreground shadow-soft">
                    {{ $product->discountBadge() }}
                </span>
            @endif

            {{-- Hidden until hover on pointer devices; always visible on touch. --}}
            <span class="hover-reveal pointer-events-none absolute inset-x-4 bottom-4 inline-flex items-center justify-center gap-2 rounded-full bg-ink/90 px-5 py-3 text-sm font-medium text-ink-foreground backdrop-blur-sm">
                View details
                <x-lucide-arrow-right class="size-4" />
            </span>
        </div>

        <div class="flex flex-1 flex-col p-6">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-base font-semibold leading-snug text-foreground transition-colors group-hover:text-primary">
                    {{ $product->name }}
                </h3>

                @if ($priceLabel)
                    <p class="shrink-0 text-right">
                        <span class="block text-base font-bold text-primary">{{ $priceLabel }}</span>
                        @if ($product->hasDiscount() && setting('shop.show_compare_at_price', true))
                            <span class="block text-xs text-muted-foreground line-through">
                                {{ \App\Models\Product::money((float) $product->compare_at_price) }}
                            </span>
                        @endif
                    </p>
                @endif
            </div>

            @if ($product->description)
                <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ $product->description }}</p>
            @endif
        </div>
    </a>
</article>

@php
    $title = $product->name.' | '.$category->name.' | '.setting('site.name');
    $description = Str::limit($product->description ?: $category->intro, 155);

    $hasVariants = $variants->isNotEmpty();
    $sizes = $variants->pluck('size')->filter()->unique()->values();
    $colours = $variants->pluck('colour')->filter()->unique()->values();

    // Only public-safe fields reach the DOM. Wholesale pricing is never
    // serialised here — it is rendered server-side for approved trade buyers only.
    $variantData = $variants->map(fn ($variant) => [
        'id' => $variant->id,
        'size' => $variant->size,
        'colour' => $variant->colour,
        'sku' => $variant->sku,
        'price' => $variant->retailPrice(),
        'priceLabel' => $variant->retailPrice() === null ? null : $product::money($variant->retailPrice()),
    ])->values();

    $gallery = $product->galleryImages();
    $cover = $gallery[0] ?? null;
    $imageUrls = $product->galleryUrls();

    $range = $product->priceRange();
    $fallbackPrice = $product->hasPriceRange() && $range
        ? 'from '.$product::money($range[0])
        : ($product->formattedPrice() ?? '');

    $offers = $hasVariants
        ? $variants->map(fn ($variant) => array_filter([
            '@type' => 'Offer',
            'sku' => $variant->sku,
            'name' => $variant->label(),
            'price' => $variant->retailPrice() === null ? null : (string) $variant->retailPrice(),
            'priceCurrency' => 'AUD',
            'availability' => 'https://schema.org/InStock',
            'url' => canonical_url(),
        ]))->all()
        : array_filter([[
            '@type' => 'Offer',
            'price' => $product->price === null ? null : (string) $product->price,
            'priceCurrency' => 'AUD',
            'availability' => 'https://schema.org/InStock',
            'url' => canonical_url(),
        ]]);

    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => rtrim(config('app.url'), '/').'/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $category->name, 'item' => route('category', $category->slug)],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $product->name, 'item' => canonical_url()],
                ],
            ],
            array_filter([
                '@type' => 'Product',
                'name' => $product->name,
                'description' => $product->description,
                // Google accepts several images per product and prefers more than
                // one; a lone image stays a plain string, which is also valid.
                'image' => count($imageUrls) === 1 ? $imageUrls[0] : $imageUrls,
                'sku' => $variants->first()?->sku,
                'category' => $category->name,
                'offers' => count($offers) === 1 ? reset($offers) : $offers,
            ]),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
@endphp

<x-layouts.site :title="$title" :description="$description">
    <x-slot:head>
        <script type="application/ld+json">{!! $jsonLd !!}</script>
    </x-slot:head>

    {{-- pt-20 clears the fixed header, matching the other pages. --}}
    <section class="pt-20 lg:pt-28">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex flex-wrap items-center gap-2 text-sm text-muted-foreground">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-primary">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('category', $category->slug) }}" class="transition-colors hover:text-primary">{{ $category->name }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="font-medium text-foreground" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>

            {{-- One component spans both columns: the gallery and the variant
                 picker share the selected colour, so a second source of truth
                 would only be a chance to disagree. --}}
            <div class="grid gap-10 lg:grid-cols-2 lg:gap-16"
                 x-data="productDetail(@js($variantData), @js($gallery))"
                 x-on:keydown.escape.window="lightbox && close()"
                 x-on:keydown.left.window="lightbox && prev()"
                 x-on:keydown.right.window="lightbox && next()">

                {{-- Gallery --}}
                <div>
                    <div class="relative overflow-hidden rounded-3xl bg-sand shadow-card">
                        @if ($cover)
                            <button type="button"
                                    x-on:click="open()"
                                    x-bind:aria-label="'Enlarge ' + (current ? current.alt : @js($cover['alt']))"
                                    class="block w-full cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                {{-- Rendered server-side so the cover is the LCP
                                     image and shows without JavaScript; Alpine
                                     swaps it once a colour or thumbnail is chosen. --}}
                                <img src="{{ $cover['src'] }}"
                                     alt="{{ $cover['alt'] }}"
                                     x-bind:src="current ? current.src : @js($cover['src'])"
                                     x-bind:alt="current ? current.alt : @js($cover['alt'])"
                                     width="1024"
                                     height="1280"
                                     fetchpriority="high"
                                     class="aspect-[4/5] w-full object-cover">
                            </button>
                        @else
                            <div class="flex aspect-[4/5] w-full items-center justify-center" aria-hidden="true">
                                <x-lucide-shopping-bag class="size-14 text-muted-foreground/40" stroke-width="1.25" />
                            </div>
                        @endif

                        @if ($product->discountBadge())
                            <span class="pointer-events-none absolute left-5 top-5 rounded-full bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground shadow-card">
                                {{ $product->discountBadge() }}
                            </span>
                        @endif
                    </div>

                    {{-- Thumbnails, hidden when the current colour has only one image --}}
                    <div class="mt-4 grid grid-cols-5 gap-3" x-show="hasGallery" x-cloak>
                        <template x-for="(image, i) in visible" x-bind:key="image.src">
                            <button type="button"
                                    x-on:click="goTo(i)"
                                    x-bind:aria-label="'Show ' + image.alt"
                                    x-bind:aria-current="isCurrent(i)"
                                    x-bind:class="isCurrent(i) ? 'ring-2 ring-primary' : 'ring-1 ring-border hover:ring-primary/50'"
                                    class="overflow-hidden rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                <img x-bind:src="image.src"
                                     x-bind:alt="image.alt"
                                     loading="lazy"
                                     class="aspect-square w-full object-cover">
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Details --}}
                <div>
                    <p class="eyebrow">{{ $category->eyebrowText() }}</p>
                    <h1 class="mt-3 text-4xl font-bold leading-tight sm:text-5xl">{{ $product->name }}</h1>

                    <div class="mt-6 flex flex-wrap items-baseline gap-3">
                        @if ($hasVariants)
                            <span class="text-3xl font-bold text-primary"
                                  x-text="selectedPriceLabel ?? @js($fallbackPrice)"></span>
                        @elseif ($product->formattedPrice())
                            <span class="text-3xl font-bold text-primary">{{ $product->formattedPrice() }}</span>
                        @endif

                        @if ($product->hasDiscount() && setting('shop.show_compare_at_price', true))
                            <span class="text-lg text-muted-foreground line-through">
                                {{ $product::money((float) $product->compare_at_price) }}
                            </span>
                        @endif
                    </div>

                    @if ($product->description)
                        <p class="mt-6 text-base leading-relaxed text-muted-foreground">{{ $product->description }}</p>
                    @endif

                    @if ($sizes->isNotEmpty())
                        <fieldset class="mt-9">
                            <legend class="text-sm font-semibold text-foreground">Size</legend>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($sizes as $size)
                                    <button type="button"
                                            x-on:click="selectSize(@js($size))"
                                            x-bind:class="size === @js($size)
                                                ? 'border-primary bg-primary text-primary-foreground'
                                                : 'border-border bg-card text-foreground hover:border-primary'"
                                            x-bind:disabled="! sizeAvailable(@js($size))"
                                            class="min-w-14 rounded-full border px-5 py-3 text-sm font-medium shadow-soft transition-colors disabled:cursor-not-allowed disabled:opacity-40">
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    @if ($colours->isNotEmpty())
                        <fieldset class="mt-7">
                            <legend class="text-sm font-semibold text-foreground">Colour</legend>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($colours as $colour)
                                    <button type="button"
                                            x-on:click="selectColour(@js($colour))"
                                            x-bind:class="colour === @js($colour)
                                                ? 'border-primary bg-primary text-primary-foreground'
                                                : 'border-border bg-card text-foreground hover:border-primary'"
                                            x-bind:disabled="! colourAvailable(@js($colour))"
                                            class="rounded-full border px-5 py-3 text-sm font-medium shadow-soft transition-colors disabled:cursor-not-allowed disabled:opacity-40">
                                        {{ $colour }}
                                    </button>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    <p class="mt-7 text-sm" aria-live="polite">
                        @if ($hasVariants)
                            <span x-show="selected" x-cloak class="font-medium text-foreground">
                                <span x-text="selectedLabel"></span> — in stock
                            </span>
                            <span x-show="! selected" class="text-muted-foreground">
                                Choose {{ $sizes->isNotEmpty() && $colours->isNotEmpty() ? 'a size and colour' : ($sizes->isNotEmpty() ? 'a size' : 'a colour') }} to check availability.
                            </span>
                        @else
                            <span class="text-muted-foreground">Available in store at {{ setting('contact.location') }}.</span>
                        @endif
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <x-ui.button variant="hero" size="xl" :href="route('home').'#contact'">
                            Enquire about this item
                        </x-ui.button>
                        <x-ui.button variant="quiet" size="xl" :href="route('category', $category->slug)">
                            <x-lucide-arrow-left class="size-4" />
                            Back to {{ $category->name }}
                        </x-ui.button>
                    </div>
                </div>

                {{-- Lightbox. z-[70] clears the WhatsApp button (z-50) and the
                     toast (z-[60]), which are the current ceiling. --}}
                <div x-show="lightbox"
                     x-cloak
                     x-transition:enter="transition-opacity ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:leave="transition-opacity ease-in duration-150"
                     x-transition:leave-end="opacity-0"
                     x-on:click.self="close()"
                     x-on:touchstart.passive="onTouchStart($event)"
                     x-on:touchend.passive="onTouchEnd($event)"
                     role="dialog"
                     aria-modal="true"
                     aria-label="Product images"
                     class="fixed inset-0 z-[70] flex items-center justify-center bg-ink/95 p-4 backdrop-blur-sm">

                    <button type="button"
                            x-ref="close"
                            x-on:click="close()"
                            aria-label="Close images"
                            class="absolute right-5 top-5 flex size-12 items-center justify-center rounded-full border border-ink-foreground/30 text-ink-foreground transition-colors hover:bg-ink-foreground/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink-foreground">
                        <x-lucide-x class="size-6" />
                    </button>

                    <button type="button"
                            x-show="hasGallery"
                            x-on:click="prev()"
                            aria-label="Previous image"
                            class="absolute left-4 flex size-12 items-center justify-center rounded-full border border-ink-foreground/30 text-ink-foreground transition-colors hover:bg-ink-foreground/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink-foreground sm:left-8">
                        <x-lucide-chevron-left class="size-6" />
                    </button>

                    <figure class="max-h-full">
                        {{-- src is bound to the open state, so full-size files
                             are fetched only when the lightbox is opened. --}}
                        <img x-bind:src="lightbox && current ? current.src : ''"
                             x-bind:alt="current ? current.alt : ''"
                             class="max-h-[80vh] w-auto rounded-2xl object-contain shadow-lift">
                        <figcaption class="mt-4 text-center text-sm text-ink-foreground/80">
                            <span x-text="current ? current.alt : ''"></span>
                            <span x-show="hasGallery" class="ml-2 opacity-70">
                                <span x-text="index + 1"></span> of <span x-text="visible.length"></span>
                            </span>
                        </figcaption>
                    </figure>

                    <button type="button"
                            x-show="hasGallery"
                            x-on:click="next()"
                            aria-label="Next image"
                            class="absolute right-4 flex size-12 items-center justify-center rounded-full border border-ink-foreground/30 text-ink-foreground transition-colors hover:bg-ink-foreground/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink-foreground sm:right-8">
                        <x-lucide-chevron-right class="size-6" />
                    </button>
                </div>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="bg-cream py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <x-reveal>
                    <p class="eyebrow">More from {{ $category->name }}</p>
                    <h2 class="mt-3 text-3xl font-bold sm:text-4xl">You might also like</h2>
                </x-reveal>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $index => $item)
                        <x-reveal :delay="($index % 4) * 90" class="h-full">
                            <x-site.product-card :product="$item" />
                        </x-reveal>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-site.contact />
</x-layouts.site>

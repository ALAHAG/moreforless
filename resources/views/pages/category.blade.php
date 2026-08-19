@php
    $title = $category->name.' Clothing | '.setting('site.name');
    $description = Str::limit($category->intro, 155);

    $home = rtrim(config('app.url'), '/').'/';

    // Built here rather than via @json — Blade's directive parser cannot handle
    // multi-line arrays containing nested brackets.
    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $category->name, 'item' => canonical_url()],
                ],
            ],
            [
                '@type' => 'ItemList',
                'name' => $category->name.' clothing',
                'description' => $category->intro,
                'url' => canonical_url(),
                'numberOfItems' => $products->count(),
                'itemListElement' => $products->values()->map(fn ($product, $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => array_filter([
                        '@type' => 'Product',
                        'name' => $product->name,
                        'description' => $product->description,
                        'image' => $product->imageUrl(),
                        'offers' => $product->price === null ? null : [
                            '@type' => 'Offer',
                            'price' => (string) $product->price,
                            'priceCurrency' => 'AUD',
                            'availability' => 'https://schema.org/InStock',
                        ],
                    ]),
                ])->all(),
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
@endphp

<x-layouts.site :title="$title" :description="$description">
    <x-slot:head>
        <script type="application/ld+json">{!! $jsonLd !!}</script>
    </x-slot:head>

    {{-- pt-20 clears the fixed header, matching the Hero's own offset. --}}
    <section class="surface-warm pt-20 lg:pt-28">
        <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20">
            <nav aria-label="Breadcrumb" class="mb-6">
                <ol class="flex items-center gap-2 text-sm text-muted-foreground">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-primary">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="font-medium text-foreground" aria-current="page">{{ $category->name }}</li>
                </ol>
            </nav>

            <div class="grid items-center gap-12 lg:grid-cols-2">
                <x-reveal>
                    <p class="eyebrow">{{ $category->eyebrowText() }}</p>
                    <h1 class="mt-3 text-4xl font-bold sm:text-5xl">{{ $category->headingText() }}</h1>
                    <p class="mt-4 max-w-lg text-base leading-relaxed text-muted-foreground">{{ $category->intro }}</p>

                    <ul class="mt-8 grid gap-4 sm:grid-cols-3">
                        @foreach ($category->highlight_cards ?? [] as $card)
                            <li class="rounded-2xl border border-border bg-card p-5 shadow-soft">
                                <h2 class="text-base font-semibold text-foreground">{{ $card['title'] }}</h2>
                                <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ $card['description'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </x-reveal>

                <x-reveal :delay="120">
                    <div class="overflow-hidden rounded-3xl shadow-card">
                        @if ($category->imageUrl())
                            <img src="{{ $category->imageUrl() }}"
                                 alt="{{ $category->image_alt }}"
                                 width="1024"
                                 height="1280"
                                 class="aspect-[4/3] w-full object-cover lg:aspect-[4/3.2]">
                        @else
                            <div class="aspect-[4/3] w-full bg-sand lg:aspect-[4/3.2]" aria-hidden="true"></div>
                        @endif
                    </div>
                </x-reveal>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <x-reveal class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">The range</p>
                    <h2 class="mt-3 text-3xl font-bold sm:text-4xl">{{ $category->name }}'s Clothing</h2>
                </div>

                @if ($products->isNotEmpty())
                    <p class="text-sm text-muted-foreground">
                        {{ trans_choice(':count item|:count items', $products->count(), ['count' => $products->count()]) }}
                    </p>
                @endif
            </x-reveal>

            @if ($products->isEmpty())
                <div class="mt-10 rounded-3xl border border-dashed border-border bg-card p-12 text-center">
                    <x-lucide-shopping-bag class="mx-auto size-10 text-muted-foreground/40" stroke-width="1.25" />
                    <p class="mt-4 text-base font-semibold text-foreground">Nothing here just yet</p>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-muted-foreground">
                        We're still adding to this range. Get in touch and we'll let you know what's in store.
                    </p>
                    <x-ui.button variant="quiet" size="pill" class="mt-6" :href="route('home').'#contact'">
                        Contact us
                        <x-lucide-arrow-right class="size-4" />
                    </x-ui.button>
                </div>
            @else
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($products as $index => $product)
                        <x-reveal :delay="($index % 4) * 90" class="h-full">
                            <x-site.product-card :product="$product" />
                        </x-reveal>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <x-site.social-links />
    <x-site.contact />
</x-layouts.site>

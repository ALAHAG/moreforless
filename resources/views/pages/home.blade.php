@php
    $socials = collect([
        setting('social.facebook'),
        setting('social.instagram'),
        setting('social.tiktok'),
    ])->filter()->values()->all();

    // Built here rather than via @json — Blade's directive parser cannot handle
    // multi-line arrays containing nested brackets.
    $jsonLd = json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'ClothingStore',
        'name' => setting('site.name'),
        'slogan' => setting('site.tagline'),
        'description' => setting('seo.description'),
        'url' => canonical_url(),
        'image' => social_image_url(),
        'email' => setting('contact.email'),
        'telephone' => setting('contact.phone'),
        'address' => array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => setting('contact.street'),
            'addressLocality' => setting('contact.locality'),
            'addressRegion' => setting('contact.region'),
            'postalCode' => setting('contact.postcode'),
            'addressCountry' => 'AU',
        ]),
        'hasMap' => setting('contact.map_url'),
        'sameAs' => $socials,
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
@endphp

<x-layouts.site>
    <x-slot:head>
        <script type="application/ld+json">{!! $jsonLd !!}</script>
    </x-slot:head>

    <x-site.hero :slides="$slides" />
    <x-site.store-visit />
    <x-site.categories :categories="$categories" />
    <x-site.values />
    <x-site.statement />

    @foreach ($featured as $category)
        <x-site.clothing-section :category="$category" />
    @endforeach

    <x-site.about />
    <x-site.social-links />
    <x-site.contact />
</x-layouts.site>

<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $pageTitle = $title ?? setting('seo.title');
        $pageDescription = $description ?? setting('seo.description');
        $socialImage = social_image_url();
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ canonical_url() }}">

    <meta property="og:site_name" content="{{ setting('site.name') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ canonical_url() }}">
    <meta property="og:locale" content="en_AU">

    @if ($socialImage)
        <meta property="og:image" content="{{ $socialImage }}">
        <meta property="og:image:alt" content="{{ setting('site.name') }} — {{ setting('site.tagline') }}">
        <meta name="twitter:image" content="{{ $socialImage }}">
        <meta name="twitter:card" content="summary_large_image">
    @else
        <meta name="twitter:card" content="summary">
    @endif

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,700;12..96,800&family=DM+Sans:wght@400;500;600&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{ $head ?? '' }}
</head>
{{-- No header or footer navigation: every link would lead to a page that
     redirects straight back here while the site is held. --}}
<body class="min-h-screen bg-background">
    <main id="main">
        {{ $slot }}
    </main>

    <x-site.whatsapp-button />
</body>
</html>

@php
    $socials = [
        ['label' => 'Facebook', 'href' => setting('social.facebook'), 'icon' => 'facebook'],
        ['label' => 'Instagram', 'href' => setting('social.instagram'), 'icon' => 'instagram'],
        ['label' => 'TikTok', 'href' => setting('social.tiktok'), 'icon' => 'music-2'],
    ];
    $quickLinks = collect($navLinks)->reject(fn ($link) => $link['label'] === 'Home')->all();
@endphp

<footer class="border-t border-border bg-background py-14">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-10 md:grid-cols-3">
            <div>
                <x-site.logo class="h-14 text-2xl" />
                <p class="mt-2 text-sm text-muted-foreground">{{ setting('site.tagline') }}</p>
            </div>

            <nav aria-label="Footer" class="md:justify-self-center">
                <ul class="flex flex-wrap gap-x-6 gap-y-3">
                    @foreach ($quickLinks as $link)
                        <li>
                            <a href="{{ $link['href'] }}"
                               class="text-sm text-muted-foreground transition-colors hover:text-primary">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <ul class="flex gap-3 md:justify-self-end">
                @foreach ($socials as $social)
                    @if ($social['href'])
                        <li>
                            <a href="{{ $social['href'] }}"
                               target="_blank"
                               rel="noreferrer noopener"
                               aria-label="{{ $social['label'] }}"
                               class="flex size-11 items-center justify-center rounded-full border border-border text-foreground transition-colors hover:border-primary hover:text-primary">
                                <x-dynamic-component :component="'lucide-'.$social['icon']" class="size-5" stroke-width="1.5" />
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>

        <div class="mt-12 flex flex-col gap-2 border-t border-border pt-6 text-xs text-muted-foreground sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ setting('site.name') }}. All rights reserved.</p>
            <p>{{ setting('contact.location') }}</p>
        </div>
    </div>
</footer>

@php
    use Illuminate\Support\Carbon;

    $title = setting('site.name').' | '.setting('coming_soon.eyebrow', 'Opening soon');
    $description = setting('coming_soon.body');

    // The admin types a local date; the app runs in UTC. Interpreting it in the
    // business timezone and emitting an ISO string with its offset is what keeps
    // the countdown honest — parsing it as UTC would move launch by ten hours.
    $launchAt = null;

    if ($raw = setting('site.launch_at')) {
        try {
            $launchAt = Carbon::parse($raw, config('site.timezone'));
        } catch (\Throwable) {
            // A malformed date hides the countdown rather than breaking the page.
            $launchAt = null;
        }
    }

    $mapUrl = setting('contact.map_url');
    $email = setting('contact.email');
    $phone = setting('contact.phone');

    $socials = collect([
        ['label' => 'Facebook', 'href' => setting('social.facebook'), 'icon' => 'facebook'],
        ['label' => 'Instagram', 'href' => setting('social.instagram'), 'icon' => 'instagram'],
        ['label' => 'TikTok', 'href' => setting('social.tiktok'), 'icon' => 'music-2'],
    ])->filter(fn ($s) => filled($s['href']));
@endphp

<x-layouts.bare :title="$title" :description="$description">
    <div class="relative isolate flex min-h-screen flex-col overflow-hidden">
        {{-- Warm gradient wash, reusing the existing surface treatment. --}}
        <div class="surface-warm absolute inset-0 -z-10" aria-hidden="true"></div>

        <div class="mx-auto flex w-full max-w-4xl flex-1 flex-col items-center justify-center px-5 py-16 text-center sm:px-8">

            <x-site.logo class="h-20 text-3xl sm:h-24 sm:text-4xl" />

            <p class="eyebrow mt-10">{{ setting('coming_soon.eyebrow', 'Opening soon') }}</p>

            <h1 class="mt-4 text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl">
                {{ setting('coming_soon.heading', 'Our new site is on its way') }}
            </h1>

            @if (setting('coming_soon.body'))
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-muted-foreground sm:text-lg">
                    {{ setting('coming_soon.body') }}
                </p>
            @endif

            {{-- Countdown --}}
            @if ($launchAt)
                <div x-data="countdown(@js($launchAt->toIso8601String()))" class="mt-12 w-full">
                    <div x-show="! passed" class="flex flex-wrap items-stretch justify-center gap-3 sm:gap-4">
                        @foreach ([['days', 'Days'], ['hours', 'Hours'], ['minutes', 'Minutes'], ['seconds', 'Seconds']] as [$key, $label])
                            <div class="min-w-20 flex-1 rounded-2xl border border-border bg-card px-4 py-5 shadow-soft sm:min-w-28 sm:flex-none">
                                <span class="block font-display text-3xl font-bold tabular-nums text-primary sm:text-5xl"
                                      x-text="pad({{ $key }})">--</span>
                                <span class="mt-1 block text-xs font-semibold uppercase tracking-[0.18em] text-muted-foreground">
                                    {{ $label }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Once the date passes, the page stops promising a date it
                         has already missed. --}}
                    <p x-show="passed" x-cloak class="text-lg font-semibold text-primary">
                        We are putting the finishing touches on — check back very soon.
                    </p>

                    <p class="mt-5 text-sm text-muted-foreground">
                        <span x-show="! passed">
                            Launching {{ $launchAt->format('j F Y') }}
                        </span>
                    </p>

                    {{-- Announced once rather than every second, so screen
                         readers are not flooded by the ticking clock. --}}
                    <p class="sr-only" aria-live="polite">
                        Launching on {{ $launchAt->format('j F Y') }}
                    </p>
                </div>
            @endif

            @if (setting('coming_soon.footnote'))
                <p class="mt-12 text-sm font-semibold uppercase tracking-[0.28em] text-muted-foreground">
                    {{ setting('coming_soon.footnote') }}
                </p>
            @endif
        </div>

        {{-- Meanwhile, how to actually reach the business --}}
        <div class="border-t border-border/60 bg-background/70 backdrop-blur-sm">
            <div class="mx-auto grid w-full max-w-5xl gap-8 px-5 py-12 sm:grid-cols-2 sm:px-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-muted-foreground">
                        Come and see us
                    </p>

                    @if ($mapUrl)
                        <a href="{{ $mapUrl }}" target="_blank" rel="noreferrer noopener"
                           class="mt-3 flex items-start gap-3 text-base font-medium transition-colors hover:text-primary">
                            <x-lucide-map-pin class="mt-0.5 size-5 shrink-0 text-primary" stroke-width="1.5" />
                            {{ setting('contact.location') }}
                        </a>
                    @else
                        <p class="mt-3 flex items-start gap-3 text-base font-medium">
                            <x-lucide-map-pin class="mt-0.5 size-5 shrink-0 text-primary" stroke-width="1.5" />
                            {{ setting('contact.location') }}
                        </p>
                    @endif
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-muted-foreground">
                        Get in touch
                    </p>

                    <ul class="mt-3 space-y-2 text-base font-medium">
                        @if ($email)
                            <li>
                                <a href="mailto:{{ $email }}" class="flex items-center gap-3 transition-colors hover:text-primary">
                                    <x-lucide-mail class="size-5 shrink-0 text-primary" stroke-width="1.5" />
                                    {{ $email }}
                                </a>
                            </li>
                        @endif

                        @if ($phone)
                            <li>
                                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="flex items-center gap-3 transition-colors hover:text-primary">
                                    <x-lucide-phone class="size-5 shrink-0 text-primary" stroke-width="1.5" />
                                    {{ $phone }}
                                </a>
                            </li>
                        @endif
                    </ul>

                    @if ($socials->isNotEmpty())
                        <ul class="mt-5 flex gap-3">
                            @foreach ($socials as $social)
                                <li>
                                    <a href="{{ $social['href'] }}" target="_blank" rel="noreferrer noopener"
                                       aria-label="{{ $social['label'] }}"
                                       class="flex size-11 items-center justify-center rounded-full border border-border text-foreground transition-colors hover:border-primary hover:text-primary">
                                        <x-dynamic-component :component="'lucide-'.$social['icon']" class="size-5" stroke-width="1.5" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <p class="pb-8 text-center text-xs text-muted-foreground">
                &copy; {{ now()->year }} {{ setting('site.name') }}. {{ setting('contact.location') }}
            </p>
        </div>
    </div>
</x-layouts.bare>

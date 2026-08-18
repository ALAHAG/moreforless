@php
    $socials = collect([
        ['label' => 'Facebook', 'href' => setting('social.facebook'), 'icon' => 'facebook'],
        ['label' => 'Instagram', 'href' => setting('social.instagram'), 'icon' => 'instagram'],
        ['label' => 'TikTok', 'href' => setting('social.tiktok'), 'icon' => 'music-2'],
    ])->filter(fn ($social) => filled($social['href']));
@endphp

<section id="follow" class="py-20 sm:py-28">
    <div class="mx-auto max-w-5xl px-5 sm:px-8">
        <x-reveal>
            <div class="rounded-[2rem] bg-ink px-6 py-14 text-center shadow-lift sm:px-14">
                <p class="eyebrow text-ink-foreground/70">{{ setting('follow.eyebrow') }}</p>
                <h2 class="mt-3 text-4xl font-bold text-ink-foreground sm:text-5xl">
                    {{ setting('follow.heading') }}
                </h2>
                <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-ink-foreground/80">
                    {{ setting('follow.body') }}
                </p>

                <ul class="mt-10 flex flex-col items-stretch justify-center gap-4 sm:flex-row">
                    @foreach ($socials as $social)
                        <li>
                            <a href="{{ $social['href'] }}"
                               target="_blank"
                               rel="noreferrer noopener"
                               class="flex items-center justify-center gap-3 rounded-2xl border border-ink-foreground/25 bg-ink-foreground/10 px-8 py-5 text-base font-medium text-ink-foreground transition-all duration-300 hover:-translate-y-1 hover:bg-ink-foreground/20">
                                <x-dynamic-component :component="'lucide-'.$social['icon']" class="size-6" stroke-width="1.6" />
                                {{ $social['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if (setting('social.instagram'))
                    <x-ui.button variant="hero" size="xl" class="mt-10"
                                 :href="setting('social.instagram')"
                                 target="_blank" rel="noreferrer noopener">
                        {{ setting('follow.cta_label') }}
                    </x-ui.button>
                @endif
            </div>
        </x-reveal>
    </div>
</section>

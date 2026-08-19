<header x-data="siteHeader"
        :class="scrolled ? 'bg-background/95 shadow-soft backdrop-blur-md' : 'bg-background/80 backdrop-blur-sm'"
        class="fixed inset-x-0 top-0 z-50 transition-all duration-300">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8 lg:h-28">
        <a href="{{ route('home') }}" aria-label="{{ setting('site.name') }} home" class="flex items-center">
            <x-site.logo class="transition-all duration-300"
                         x-bind:class="scrolled ? 'h-11 lg:h-16 text-xl' : 'h-14 lg:h-20 text-2xl'" />
        </a>

        <nav aria-label="Main" class="hidden items-center gap-8 lg:flex">
            @foreach ($navLinks as $link)
                <a href="{{ $link['href'] }}"
                   @if (! empty($link['style'])) style="{{ $link['style'] }}" @endif
                   @class([
                       'text-sm font-medium transition-colors',
                       'text-muted-foreground hover:text-primary' => empty($link['style']),
                       'font-semibold' => ! empty($link['style']),
                       'rounded-full px-4 py-2 shadow-soft' => ! empty($link['highlight']),
                   ])>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <x-ui.button variant="hero" size="pill" class="hidden sm:inline-flex"
                         :href="route('home').'#follow'">
                Follow Us
            </x-ui.button>

            <x-ui.button variant="ghost" size="icon" class="lg:hidden"
                         x-on:click="toggle()"
                         ::aria-label="open ? 'Close menu' : 'Open menu'"
                         ::aria-expanded="open.toString()">
                <span x-show="!open"><x-lucide-menu class="size-4" /></span>
                <span x-show="open" x-cloak><x-lucide-x class="size-4" /></span>
            </x-ui.button>
        </div>
    </div>

    <div x-show="open" x-cloak class="border-t border-border bg-background/98 backdrop-blur-md lg:hidden">
        <nav aria-label="Mobile" class="mx-auto flex max-w-7xl flex-col px-5 py-3 sm:px-8">
            @foreach ($navLinks as $link)
                <a href="{{ $link['href'] }}"
                   x-on:click="close()"
                   @if (! empty($link['style'])) style="{{ $link['style'] }}" @endif
                   @class([
                       'border-b border-border/60 py-4 text-base last:border-0',
                       'font-medium text-foreground' => empty($link['style']),
                       'font-semibold' => ! empty($link['style']),
                       'my-2 rounded-xl border-0 px-4 text-center' => ! empty($link['highlight']),
                   ])>
                    {{ $link['label'] }}
                </a>
            @endforeach

            <x-ui.button variant="hero" size="pill" class="mt-4 mb-2 w-full"
                         :href="route('home').'#follow'" x-on:click="close()">
                Follow Us
            </x-ui.button>
        </nav>
    </div>
</header>

@php
    // The floating WhatsApp button occupies the bottom-right corner, so lift the
    // toast above it when it is actually showing. Same condition as the button
    // itself: enabled AND a number present.
    $whatsappVisible = setting('whatsapp.enabled', true) && filled(setting('whatsapp.number'));
@endphp

@if (session('status'))
    {{-- Replaces sonner from the React build: same role, no dependency. --}}
    <div x-data="{ show: true }"
         x-show="show"
         x-cloak
         x-init="setTimeout(() => show = false, 6000)"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-end="opacity-0 translate-y-3"
         role="status"
         aria-live="polite"
         @class([
             'fixed right-5 z-[60] max-w-sm rounded-2xl border border-border bg-card p-5 shadow-lift',
             'bottom-5' => ! $whatsappVisible,
             'bottom-28' => $whatsappVisible,
         ])>
        <div class="flex items-start gap-3">
            <x-lucide-circle-check class="mt-0.5 size-5 shrink-0 text-primary" stroke-width="1.5" />
            <div>
                <p class="text-sm font-semibold text-foreground">{{ session('status') }}</p>
                @if (session('status_description'))
                    <p class="mt-1 text-sm text-muted-foreground">{{ session('status_description') }}</p>
                @endif
            </div>
            <button type="button"
                    x-on:click="show = false"
                    aria-label="Dismiss"
                    class="ml-2 text-muted-foreground transition-colors hover:text-foreground">
                <x-lucide-x class="size-4" />
            </button>
        </div>
    </div>
@endif

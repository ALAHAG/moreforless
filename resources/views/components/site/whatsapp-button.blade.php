@php
    // wa.me needs digits only, in international format: "+61 400 000 000" -> "61400000000".
    $number = preg_replace('/\D+/', '', (string) setting('whatsapp.number'));
    $message = trim((string) setting('whatsapp.message'));
    $label = setting('whatsapp.label', 'Chat with us on WhatsApp');

    $href = $number
        ? 'https://wa.me/'.$number.($message !== '' ? '?text='.rawurlencode($message) : '')
        : null;
@endphp

{{-- Renders only when switched on AND a number exists: a floating button that
     opens an empty chat is worse than no button at all. --}}
@if (setting('whatsapp.enabled', true) && $href)
    <a href="{{ $href }}"
       target="_blank"
       rel="noreferrer noopener"
       aria-label="{{ $label }}"
       {{-- z-50 keeps it above page content but below the toast (z-60), so a
            confirmation message is never obscured by it. --}}
       class="group fixed bottom-6 right-6 z-50 flex size-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lift transition-transform duration-300 hover:scale-110 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366] focus-visible:ring-offset-2 sm:size-16">

        {{-- Lucide dropped brand marks, so this is WhatsApp's own glyph inline.
             The brand green is intentionally a literal, not a design token: it
             belongs to WhatsApp, not to this site's palette. --}}
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"
             class="size-7 sm:size-8">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
        </svg>

        {{-- Name the destination on hover for pointer users; the aria-label
             already covers screen readers, so this is hidden from them. --}}
        <span aria-hidden="true"
              class="pointer-events-none absolute right-full mr-3 hidden whitespace-nowrap rounded-full bg-ink px-4 py-2 text-sm font-medium text-ink-foreground opacity-0 shadow-card transition-opacity duration-300 group-hover:opacity-100 lg:block">
            {{ $label }}
        </span>
    </a>
@endif

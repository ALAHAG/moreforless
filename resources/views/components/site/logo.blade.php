@php
    $logo = setting('site.logo');
    $name = setting('site.name', 'More For Less');

    // Intrinsic dimensions come from the file itself — the logo is admin-editable,
    // so hardcoding a ratio would cause layout shift the moment it is replaced.
    // Disk-agnostic and cached; see image_dimensions() in app/helpers.php.
    $size = image_dimensions($logo);
@endphp

@if ($logo)
    <img src="{{ media_disk()->url($logo) }}"
         alt="{{ $name }} logo"
         @if ($size) width="{{ $size[0] }}" height="{{ $size[1] }}" @endif
         {{ $attributes->class('w-auto') }}>
@else
    {{-- Typographic fallback until a logo is uploaded in the admin panel. --}}
    <span {{ $attributes->class('flex items-center font-display font-extrabold leading-none tracking-tight') }}
          role="img"
          aria-label="{{ $name }}">
        <span class="text-primary">More</span><span class="text-foreground">For</span><span class="text-primary">Less</span>
    </span>
@endif

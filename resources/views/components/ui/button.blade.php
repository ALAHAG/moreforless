@props([
    'variant' => 'default',
    'size' => 'default',
    'href' => null,
])

@php
    // Ported from the original src/components/ui/button.tsx cva map.
    $base = 'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0';

    $variants = [
        'default' => 'bg-primary text-primary-foreground shadow hover:bg-primary/90',
        'destructive' => 'bg-destructive text-destructive-foreground shadow-sm hover:bg-destructive/90',
        'outline' => 'border border-input bg-background shadow-sm hover:bg-accent hover:text-accent-foreground',
        'secondary' => 'bg-secondary text-secondary-foreground shadow-sm hover:bg-secondary/80',
        'ghost' => 'hover:bg-accent hover:text-accent-foreground',
        'link' => 'text-primary underline-offset-4 hover:underline',
        'hero' => 'bg-primary text-primary-foreground shadow-card hover:bg-primary/90 hover:-translate-y-0.5 transition-all duration-300',
        'ink' => 'bg-ink text-ink-foreground shadow-soft hover:bg-ink/90 hover:-translate-y-0.5 transition-all duration-300',
        'onImage' => 'border border-ink-foreground/60 bg-ink-foreground/10 text-ink-foreground backdrop-blur-sm hover:bg-ink-foreground/20 transition-all duration-300',
        'quiet' => 'border border-border bg-card text-foreground shadow-soft hover:border-primary hover:text-primary transition-colors',
    ];

    $sizes = [
        'default' => 'h-9 px-4 py-2',
        'sm' => 'h-8 rounded-md px-3 text-xs',
        'lg' => 'h-10 rounded-md px-8',
        'pill' => 'h-12 rounded-full px-7 text-sm tracking-wide',
        'xl' => 'h-14 rounded-full px-9 text-base tracking-wide',
        'icon' => 'h-9 w-9',
    ];

    $classes = trim($base.' '.($variants[$variant] ?? $variants['default']).' '.($sizes[$size] ?? $sizes['default']));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif

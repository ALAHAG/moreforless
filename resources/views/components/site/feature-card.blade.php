@props([
    'icon' => 'sparkles',
    'title' => '',
    'description' => '',
])

<div class="rounded-3xl border border-border bg-card p-7 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-card">
    <span class="flex size-12 items-center justify-center rounded-2xl bg-accent text-primary">
        <x-dynamic-component :component="'lucide-'.$icon" class="size-6" stroke-width="1.5" />
    </span>
    <h3 class="mt-5 text-lg font-semibold text-foreground">{{ $title }}</h3>
    <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ $description }}</p>
</div>

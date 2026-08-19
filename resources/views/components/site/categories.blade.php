@props(['categories'])

{{-- Nothing to show if every category is hidden from the home page. --}}
@if ($categories->isNotEmpty())

<section id="categories" class="py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <x-reveal class="max-w-2xl">
            <p class="eyebrow">{{ setting('categories_section.eyebrow') }}</p>
            <h2 class="mt-3 text-4xl font-bold sm:text-5xl">{{ setting('categories_section.heading') }}</h2>
            <p class="mt-4 text-base leading-relaxed text-muted-foreground">
                {{ setting('categories_section.intro') }}
            </p>
        </x-reveal>

        <div class="mt-12 grid gap-7 md:grid-cols-3">
            @foreach ($categories as $index => $category)
                <x-reveal :delay="$index * 110">
                    <x-site.category-card :category="$category" />
                </x-reveal>
            @endforeach
        </div>
    </div>
</section>
@endif

@props([
    'delay' => 0,
    'as' => 'div',
])

<{{ $as }} x-data x-reveal="{{ $delay }}" data-visible="false" {{ $attributes->class('reveal') }}>
    {{ $slot }}
</{{ $as }}>

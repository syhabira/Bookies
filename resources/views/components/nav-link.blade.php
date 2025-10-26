@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-forest px-1 pt-1 text-sm font-semibold text-forest transition'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-semibold text-dusk/60 transition hover:border-mint-300 hover:text-forest focus:outline-none focus-visible:border-mint-300 focus-visible:text-forest';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-forest text-start text-base font-semibold text-forest bg-mint-100 focus:outline-none focus:bg-mint-100 focus:text-forest focus:border-forest transition'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-semibold text-dusk/70 transition hover:border-mint-300 hover:bg-mint-50 hover:text-forest focus:outline-none focus-visible:border-mint-300 focus-visible:bg-mint-50 focus-visible:text-forest';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

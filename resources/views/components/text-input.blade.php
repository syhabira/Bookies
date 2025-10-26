@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'form-control disabled:cursor-not-allowed disabled:bg-sand/70 disabled:text-dusk/40']) }}>

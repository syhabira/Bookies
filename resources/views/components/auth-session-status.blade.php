@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-mint-300 bg-mint-50 px-4 py-3 text-sm font-medium text-forest']) }}>
        {{ $status }}
    </div>
@endif

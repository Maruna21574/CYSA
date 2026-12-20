@props(['variant' => 'primary', 'href'])

@php
    $variants = [
        'primary' => 'bg-brand-600 text-white shadow-brand-900/20 hover:bg-brand-800',
        'secondary' => 'border border-brand-200 bg-white text-brand-900 hover:border-brand-600 hover:bg-brand-50',
    ];
@endphp

<a href="{{ $href }}" data-variant="{{ $variant }}" {{ $attributes->class([
    'inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold shadow-md transition',
    'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600',
    $variants[$variant] ?? $variants['primary'],
]) }}>
    {{ $slot }}
</a>

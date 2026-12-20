@props(['variant' => 'primary', 'type' => 'submit'])

@php
    $variants = [
        'primary' => 'bg-brand-600 text-white shadow-brand-900/20 hover:bg-brand-800 focus-visible:outline-brand-600',
        'secondary' => 'border border-brand-200 bg-white text-brand-900 hover:border-brand-600 hover:bg-brand-50 focus-visible:outline-brand-600',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus-visible:outline-red-600',
    ];
@endphp

{{-- Livewire adds data-loading to the element that triggered a request, which dims the button meanwhile. --}}
<button type="{{ $type }}" data-variant="{{ $variant }}" {{ $attributes->class([
    'inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold shadow-md transition',
    'focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-not-allowed disabled:opacity-60 data-loading:opacity-60',
    $variants[$variant] ?? $variants['primary'],
]) }}>
    {{ $slot }}
</button>

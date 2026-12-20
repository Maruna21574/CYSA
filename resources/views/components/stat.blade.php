@props(['label', 'value', 'hint' => null, 'icon' => null, 'color' => 'slate', 'href' => null])

@php
    $tone = match ($color) {
        'rose', 'amber' => 'bg-rose-600 shadow-rose-600/30',
        'blue', 'violet' => 'bg-accent shadow-accent/30',
        default => 'bg-brand-600 shadow-brand-600/30',
    };
    $card = 'rounded-2xl border border-brand-100 bg-white p-5 shadow-lg shadow-brand-900/5';
@endphp

@if ($href)
<a href="{{ $href }}" {{ $attributes->class(['block transition hover:-translate-y-0.5 hover:border-brand-600 hover:shadow-xl focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600', $card]) }}>
@else
<div {{ $attributes->class($card) }}>
@endif
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-semibold text-slate-600">{{ $label }}</p>
        @if ($icon)
            <span class="flex size-11 shrink-0 items-center justify-center rounded-xl text-white shadow-lg {{ $tone }}"><x-icon :name="$icon" class="size-5" /></span>
        @endif
    </div>
    <p class="font-display mt-2 text-4xl font-bold tracking-tight tabular-nums text-brand-900">{{ $value }}</p>
    @if ($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
@if ($href)
</a>
@else
</div>
@endif

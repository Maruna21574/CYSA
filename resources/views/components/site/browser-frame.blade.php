@props(['src', 'alt', 'label', 'lazy' => true])

<figure {{ $attributes->class('overflow-hidden rounded-2xl border border-brand-200 bg-white shadow-[0_40px_80px_-30px_rgb(13_27_50/0.45)]') }}>
    <figcaption class="flex items-center gap-3 border-b border-brand-100 bg-brand-50 px-4 py-2.5">
        <span class="flex gap-1.5" aria-hidden="true">
            <span class="size-2.5 rounded-full bg-rose-500"></span>
            <span class="size-2.5 rounded-full bg-amber-400"></span>
            <span class="size-2.5 rounded-full bg-green-500"></span>
        </span>
        <span class="min-w-0 truncate text-xs font-semibold text-slate-500">{{ $label }}</span>
    </figcaption>
    <img src="{{ asset($src) }}?v={{ filemtime(public_path($src)) }}" alt="{{ $alt }}" width="1600" height="1000" @if ($lazy) loading="lazy" @endif class="block aspect-[16/10] w-full object-cover object-top">
</figure>

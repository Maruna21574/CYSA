@props(['tabs', 'active', 'label'])

{{-- Section switcher of a detail page. $tabs: key => [label, url, icon]. --}}
<nav {{ $attributes->class('mb-6 flex max-w-full flex-wrap gap-1 rounded-2xl border border-brand-100 bg-white p-1.5 shadow-lg shadow-brand-900/5 sm:w-fit') }} aria-label="{{ $label }}">
    @foreach ($tabs as $key => [$text, $url, $icon])
        <a href="{{ $url }}" @if ($active === $key) aria-current="page" @endif @class([
            'flex flex-1 items-center justify-center gap-2 rounded-xl px-3 sm:flex-none sm:px-4 py-2 text-sm font-semibold whitespace-nowrap transition focus-visible:outline-2 focus-visible:outline-brand-600',
            'bg-brand-600 text-white shadow-md shadow-brand-900/20' => $active === $key,
            'text-slate-600 hover:bg-brand-50 hover:text-brand-900' => $active !== $key,
        ])><x-icon :name="$icon" class="size-4" />{{ $text }}</a>
    @endforeach
</nav>

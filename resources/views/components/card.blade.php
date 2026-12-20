@props(['title' => null])

<section {{ $attributes->class('rounded-2xl border border-brand-100 bg-white p-6 shadow-lg shadow-brand-900/5') }}>
    @if ($title)
        <h2 class="mb-4 flex items-center gap-2.5 text-lg font-bold text-brand-900"><span class="h-5 w-1 shrink-0 rounded-full bg-rose-600" aria-hidden="true"></span>{{ $title }}</h2>
    @endif

    {{ $slot }}
</section>

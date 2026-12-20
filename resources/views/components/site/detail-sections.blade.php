@props(['id', 'title'])

{{-- One titled block of a detail page; the id is the target of the page's own tabs. --}}
<section id="{{ $id }}" {{ $attributes->class('mx-auto max-w-6xl scroll-mt-40 px-5 py-14 sm:px-8 lg:py-20') }} aria-labelledby="{{ $id }}-nadpis">
    <h2 id="{{ $id }}-nadpis" class="reveal font-display text-center text-3xl font-bold tracking-tight text-balance text-brand-900 sm:text-4xl">{{ $title }}</h2>
    {{ $slot }}
</section>

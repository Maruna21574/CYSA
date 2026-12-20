@props(['parentRoute', 'parentLabel', 'kicker', 'title', 'lead', 'icon', 'tabs'])

<section class="relative isolate overflow-hidden bg-linear-to-b from-brand-100 via-brand-50 to-white px-5 pt-14 pb-16 sm:px-8 lg:pb-20">
    <div class="pointer-events-none absolute -top-40 -right-32 -z-10 size-[30rem] rounded-full bg-accent/20 blur-3xl" aria-hidden="true"></div>

    <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 lg:grid-cols-2">
        <div class="min-w-0">
            <nav aria-label="{{ __('Navigačná cesta') }}" class="text-sm font-semibold text-slate-600">
                <a href="{{ route($parentRoute) }}" class="hover:text-rose-600 hover:underline">{{ $parentLabel }}</a>
                <span aria-hidden="true" class="mx-1.5 text-brand-400">/</span>
                <span aria-current="page">{{ $title }}</span>
            </nav>
            <p class="mt-8 flex items-center gap-3 text-sm font-bold tracking-widest text-rose-600 uppercase">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-brand-600 text-white"><x-icon :name="$icon" class="size-6" /></span>{{ $kicker }}
            </p>
            <h1 class="rise font-display mt-5 text-4xl font-bold tracking-tight text-balance text-brand-900 sm:text-5xl lg:text-6xl">{{ $title }}</h1>
            <p class="rise mt-6 text-lg leading-8 text-slate-700 [--delay:.15s]">{{ $lead }}</p>
            <a href="{{ route('site.contact') }}" class="rise group mt-8 inline-flex items-center gap-4 rounded-full bg-brand-600 py-2 pr-2 pl-7 font-semibold text-white shadow-xl shadow-brand-900/25 transition [--delay:.3s] hover:bg-brand-800">
                {{ __('Chcem ukážku') }}
                <span class="flex size-11 items-center justify-center rounded-full bg-rose-600 transition group-hover:translate-x-0.5"><x-icon name="chevron-right" class="size-5" /></span>
            </a>
        </div>

        <div class="rise min-w-0 [--delay:.25s]">{{ $slot }}</div>
    </div>
</section>

<nav class="relative z-30 -mt-6 px-3 md:sticky md:top-24" aria-label="{{ __('Obsah stránky') }}">
    <ul class="mx-auto flex w-fit max-w-full flex-wrap justify-center gap-1 rounded-3xl border border-brand-100 bg-white p-1.5 shadow-lg shadow-brand-900/10">
        @foreach ($tabs as $anchor => $label)
            <li><a href="#{{ $anchor }}" class="block rounded-full px-4 py-2 text-sm font-semibold whitespace-nowrap text-brand-900 transition hover:bg-brand-600 hover:text-white">{{ __($label) }}</a></li>
        @endforeach
    </ul>
</nav>

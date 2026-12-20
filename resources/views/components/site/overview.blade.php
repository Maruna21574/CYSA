{{-- Signposts from the home page to the other pages. --}}
<section class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-28" aria-labelledby="prehlad-nadpis">
    <h2 id="prehlad-nadpis" class="reveal font-display text-center text-4xl font-bold tracking-tight text-balance text-brand-900 sm:text-5xl">{{ __('Všetko o školení na jednom mieste') }}</h2>

    <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['site.services', 'building', 'Služby', 'Pre firmy, školiteľov, zamestnancov aj vedenie.'],
            ['site.courses', 'book', 'Kurzy', 'Osem tém od phishingu po GDPR.'],
            ['site.how', 'adjustments', 'Ako to funguje', 'Štyri kroky od účtov po certifikát.'],
            ['site.about', 'shield', 'O nás', 'Prečo učíme na príkladoch z praxe.'],
        ] as [$route, $icon, $title, $text])
            <li class="reveal group relative flex flex-col rounded-3xl border-2 border-brand-100 bg-white p-7 transition hover:border-brand-600 hover:shadow-xl hover:shadow-brand-900/10">
                <span class="flex size-14 items-center justify-center rounded-2xl bg-brand-600 text-white transition group-hover:bg-rose-600"><x-icon :name="$icon" class="size-7" /></span>
                <h3 class="font-display mt-6 text-2xl font-bold tracking-tight text-brand-900">{{ __($title) }}</h3>
                <p class="mt-2 leading-7 text-slate-700">{{ __($text) }}</p>
                <a href="{{ route($route) }}" class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-bold text-rose-600 after:absolute after:inset-0 after:rounded-3xl">
                    {{ __('Zistiť viac') }}<span class="sr-only">: {{ __($title) }}</span><x-icon name="chevron-right" class="size-4 transition group-hover:translate-x-1" />
                </a>
            </li>
        @endforeach
    </ul>

    <ul class="reveal mt-10 flex flex-wrap justify-center gap-3" aria-label="{{ __('Témy kurzov') }}">
        @foreach (\App\Support\SiteContent::topics() as [$icon, $title])
            <li><a href="{{ route('site.topic', \App\Support\SiteContent::slug($title)) }}" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-brand-50 px-5 text-sm font-semibold text-brand-900 transition hover:bg-brand-600 hover:text-white"><x-icon :name="$icon" class="size-4" />{{ __($title) }}</a></li>
        @endforeach
    </ul>
</section>

<x-site.layout :title="__($title).' – '.__('školenie pre zamestnancov').' · '.config('app.name')" :description="__($text)" class="pt-20">
    <section class="bg-linear-to-b from-brand-100 via-brand-50 to-white px-5 pt-16 pb-12 sm:px-8">
        <div class="mx-auto max-w-4xl">
            <nav aria-label="{{ __('Navigačná cesta') }}" class="text-sm font-semibold text-slate-600">
                <a href="{{ route('site.courses') }}" class="hover:text-rose-600 hover:underline">{{ __('Kurzy') }}</a>
                <span aria-hidden="true" class="mx-1.5 text-brand-400">/</span>
                <span aria-current="page">{{ __($title) }}</span>
            </nav>
            <span class="mt-8 flex size-16 items-center justify-center rounded-2xl bg-brand-600 text-white"><x-icon :name="$icon" class="size-8" /></span>
            <h1 class="font-display mt-6 text-4xl font-bold tracking-tight text-balance text-brand-900 sm:text-5xl lg:text-6xl">{{ __($title) }}</h1>
            <p class="mt-6 text-lg leading-8 text-slate-700 sm:text-xl sm:leading-9">{{ __($about) }}</p>
        </div>
    </section>

    <div class="mx-auto grid max-w-4xl gap-12 px-5 py-14 sm:px-8 md:grid-cols-2">
        <section aria-labelledby="situacie">
            <h2 id="situacie" class="font-display text-2xl font-bold text-brand-900">{{ __('Situácie z práce') }}</h2>
            <ul class="mt-5 flex flex-col gap-3">
                @foreach ($situations as $situation)
                    <li class="rounded-2xl rounded-tl-md bg-slate-100 px-5 py-4 leading-7 text-slate-800">{{ __($situation) }}</li>
                @endforeach
            </ul>
        </section>

        <section aria-labelledby="naucite">
            <h2 id="naucite" class="font-display text-2xl font-bold text-brand-900">{{ __('Čo sa zamestnanec naučí') }}</h2>
            <ol class="mt-3 divide-y divide-brand-100">
                @foreach ($skills as $skill)
                    <li class="flex items-center gap-4 py-4">
                        <span class="font-display flex size-9 shrink-0 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">{{ $loop->iteration }}</span>
                        <span class="leading-7 font-medium text-brand-900">{{ __($skill) }}</span>
                    </li>
                @endforeach
            </ol>
            <p class="mt-4 rounded-2xl border-2 border-brand-100 p-5 leading-7 text-slate-700">{{ __('Téma sa preberá výkladom na príkladoch z praxe a overuje testom s vysvetlením odpovedí.') }}</p>
        </section>
    </div>

    <nav class="mx-auto max-w-4xl px-5 pb-16 sm:px-8" aria-labelledby="dalsie">
        <h2 id="dalsie" class="font-display text-2xl font-bold text-brand-900">{{ __('Ďalšie témy') }}</h2>
        <ul class="mt-5 flex flex-wrap gap-3">
            @foreach ($others as [$otherIcon, $otherTitle])
                <li><a href="{{ route('site.topic', \App\Support\SiteContent::slug($otherTitle)) }}" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-brand-50 px-5 text-sm font-semibold text-brand-900 transition hover:bg-brand-600 hover:text-white"><x-icon :name="$otherIcon" class="size-4" />{{ __($otherTitle) }}</a></li>
            @endforeach
        </ul>
    </nav>

    <x-site.cta />
</x-site.layout>

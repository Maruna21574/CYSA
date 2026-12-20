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

    <section class="mx-auto max-w-6xl px-5 py-12 sm:px-8 lg:py-16" aria-labelledby="priklad">
        <div class="reveal grid overflow-hidden rounded-[2rem] border-2 border-brand-100 shadow-xl shadow-brand-900/10 lg:grid-cols-5">
            <div class="bg-brand-600 p-8 text-white sm:p-10 lg:col-span-2">
                <p class="text-sm font-bold tracking-widest text-rose-300 uppercase">{{ __('Príklad z praxe') }}</p>
                <h2 id="priklad" class="font-display mt-4 text-3xl font-bold tracking-tight text-balance sm:text-4xl">{{ __('Takto to vyzerá naozaj') }}</h2>
                <p class="mt-4 leading-7 text-brand-100">{{ __('Útoky a chyby zvyčajne nevyzerajú dramaticky. Vyzerajú ako obyčajná vec uprostred pracovného dňa.') }}</p>
            </div>
            <div class="bg-brand-50 p-5 sm:p-10 lg:col-span-3">
                <article class="overflow-hidden rounded-2xl bg-white shadow-lg shadow-brand-900/10">
                    <p class="border-b border-brand-100 px-5 py-3 text-sm font-semibold break-words text-slate-500 sm:px-7">{{ __($guide['example']['from']) }}</p>
                    <div class="px-5 py-5 sm:px-7 sm:py-6">
                        <h3 class="text-xl font-bold text-brand-900">{{ __($guide['example']['title']) }}</h3>
                        <p class="mt-3 leading-7 text-slate-700">{{ __($guide['example']['text']) }}</p>
                    </div>
                    <p class="flex items-center gap-3 bg-rose-600 px-5 py-3 text-sm font-bold text-white sm:px-7"><x-icon name="alert" class="size-5" />{{ __('Toto treba zastaviť včas') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-5 py-10 sm:px-8" aria-labelledby="znaky">
        <h2 id="znaky" class="reveal font-display text-center text-3xl font-bold tracking-tight text-brand-900 sm:text-4xl">{{ __('Varovné znaky') }}</h2>
        <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($guide['signs'] as [$signTitle, $signText])
                <li class="reveal rounded-3xl border-2 border-brand-100 p-6 transition hover:border-rose-600">
                    <span class="flex size-12 items-center justify-center rounded-2xl bg-rose-600 text-white"><x-icon name="alert" class="size-6" /></span>
                    <h3 class="mt-5 text-lg leading-6 font-bold text-brand-900">{{ __($signTitle) }}</h3>
                    <p class="mt-2 leading-7 text-slate-700">{{ __($signText) }}</p>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="mt-10 bg-[linear-gradient(to_bottom,white,var(--color-brand-50)_8rem,var(--color-brand-50)_calc(100%-8rem),white)] px-5 py-16 sm:px-8 lg:py-24" aria-labelledby="postup">
        <div class="mx-auto max-w-3xl">
            <h2 id="postup" class="reveal font-display text-center text-3xl font-bold tracking-tight text-brand-900 sm:text-4xl">{{ __('Čo urobiť') }}</h2>
            <ol class="mt-10 flex flex-col gap-4">
                @foreach ($guide['actions'] as [$actionTitle, $actionText])
                    <li class="reveal flex gap-5 rounded-3xl bg-white p-6 shadow-lg shadow-brand-900/5">
                        <span class="font-display flex size-12 shrink-0 items-center justify-center rounded-full bg-brand-600 text-lg font-bold text-white">{{ $loop->iteration }}</span>
                        <div>
                            <h3 class="text-lg font-bold text-brand-900">{{ __($actionTitle) }}</h3>
                            <p class="mt-1 leading-7 text-slate-700">{{ __($actionText) }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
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

    <section class="mx-auto max-w-3xl px-5 pb-16 sm:px-8" aria-labelledby="otazky">
        <h2 id="otazky" class="reveal font-display text-center text-3xl font-bold tracking-tight text-brand-900 sm:text-4xl">{{ __('Časté otázky') }}</h2>
        <div class="mt-8 flex flex-col gap-3">
            @foreach ($guide['faq'] as [$question, $answer])
                <details class="reveal group rounded-3xl border-2 border-brand-100 transition open:border-brand-600">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 text-lg font-bold text-brand-900 sm:px-7 [&::-webkit-details-marker]:hidden">
                        {{ __($question) }}
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white transition group-open:rotate-90"><x-icon name="chevron-right" class="size-5" /></span>
                    </summary>
                    <p class="px-5 pb-6 leading-7 text-slate-700 sm:px-7">{{ __($answer) }}</p>
                </details>
            @endforeach
        </div>
    </section>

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

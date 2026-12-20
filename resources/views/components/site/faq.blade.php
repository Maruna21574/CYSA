
{{-- Questions companies ask; native disclosure, no script needed --}}
<section class="mx-auto max-w-3xl px-5 pb-24 sm:px-8 lg:pb-32" aria-labelledby="otazky-nadpis">
    <h2 id="otazky-nadpis" class="reveal font-display text-center text-4xl font-bold tracking-tight text-brand-900 sm:text-5xl">{{ __('Časté otázky') }}</h2>

    <div class="mt-10 flex flex-col gap-3">
        @foreach ([
            ['Ako pridáme zamestnancov?', 'Administrátor firmy ich naimportuje zo súboru CSV alebo ich pozve e-mailom a zaradí do oddelení.'],
            ['Môžeme si vytvoriť vlastný kurz?', 'Áno. Školiteľ pripraví kapitoly, materiály a testy. AI mu vie z materiálov navrhnúť otázky, do testu sa dostanú až po jeho schválení.'],
            ['Ako zistíme, či sa ľudia niečo naučili?', 'Porovnáte vstupný a výstupný test. V analytike uvidíte úspešnosť podľa tém aj to, kto má kurz splnený.'],
            ['Dostanú účastníci certifikát?', 'Áno, vo formáte PDF s QR kódom, cez ktorý sa dá overiť jeho platnosť.'],
            ['Dá sa učiť aj z mobilu?', 'Áno, platforma funguje v prehliadači na počítači aj v telefóne.'],
        ] as [$question, $answer])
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

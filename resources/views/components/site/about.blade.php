@props(['heading' => 'h2'])

{{-- About: the lead as a large statement, the rest as two cards next to the numbers --}}
<section id="o-nas" class="scroll-mt-20 bg-[linear-gradient(to_bottom,white,var(--color-brand-50)_14rem,var(--color-brand-50)_calc(100%-14rem),white)] py-24 lg:py-32" aria-labelledby="o-nas-nadpis">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="reveal mx-auto max-w-4xl text-center">
            <{{ $heading }} id="o-nas-nadpis" class="inline-block rounded-full bg-rose-600 px-5 py-1.5 text-sm font-bold tracking-widest text-white uppercase">{{ __('O nás') }}</{{ $heading }}>
            <p class="font-display mt-8 text-2xl leading-snug font-bold tracking-tight text-balance text-brand-900 sm:text-4xl sm:leading-snug">
                {{ __('CYSA pomáha firmám a organizáciám vzdelávať zamestnancov v kybernetickej bezpečnosti. Kurzy sa zameriavajú na situácie, s ktorými sa ľudia stretávajú pri každodennej práci.') }}
            </p>
        </div>

        <div class="mt-16 grid gap-5 lg:grid-cols-3">
            @foreach ([
                ['shield', 'Učenie z praxe', 'Naším cieľom je, aby sa bezpečné správanie na internete učilo prakticky, na príkladoch z praxe – a aby firma vedela zmerať, čo sa zamestnanci naozaj naučili.'],
                ['badge', 'Školenie s dokladom', 'Rovnaké základy – rozpoznať phishing, chrániť heslá a osobné údaje – dnes potrebuje každý zamestnanec. Preto CYSA ponúka kurzy ako povinné bezpečnostné školenie s dokladom o absolvovaní.'],
            ] as [$icon, $title, $text])
                <article class="reveal rounded-[2rem] bg-white p-8 shadow-xl shadow-brand-900/5 sm:p-10">
                    <span class="flex size-14 items-center justify-center rounded-2xl bg-brand-600 text-white"><x-icon :name="$icon" class="size-7" /></span>
                    <h3 class="font-display mt-8 text-2xl font-bold tracking-tight text-brand-900">{{ __($title) }}</h3>
                    <p class="mt-4 leading-8 text-slate-700">{{ __($text) }}</p>
                </article>
            @endforeach

            <dl class="reveal grid grid-cols-2 gap-px overflow-hidden rounded-[2rem] bg-white/20">
                @foreach ([['8', 'tém kybernetickej bezpečnosti'], ['6', 'typov otázok v testoch'], ['24/7', 'prístup z počítača aj mobilu'], ['GDPR', 'bezpečné spracovanie údajov']] as [$value, $label])
                    <div class="flex flex-col justify-start bg-brand-600 p-6 text-white">
                        <dt class="mt-2 text-sm leading-6 text-brand-100">{{ __($label) }}</dt>
                        <dd class="font-display order-first text-4xl font-bold tracking-tight sm:text-5xl lg:text-4xl xl:text-5xl">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>

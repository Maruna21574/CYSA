@php
    $nav = ['sluzby' => 'Pre koho', 'ako-to-funguje' => 'Ako to funguje', 'kurzy' => 'Kurzy', 'o-nas' => 'O nás', 'kontakt' => 'Kontakt'];

    $topics = [
        ['alert', 'Phishing', 'Rozpoznanie podvodných e-mailov, SMS a falošných stránok, ktoré lákajú heslá a peniaze.'],
        ['lock', 'Heslá a autentifikácia', 'Ako vytvoriť silné heslo, prečo používať správcu hesiel a dvojfaktorové overenie.'],
        ['users', 'Sociálne inžinierstvo', 'Triky útočníkov, ktorí zneužívajú dôveru, strach alebo ochotu pomôcť.'],
        ['document', 'Osobné údaje a GDPR', 'Čo sú osobné údaje, aké práva máme a ako s údajmi zaobchádzať.'],
        ['shield', 'Malvér a podvodné aplikácie', 'Vírusy, ransomvér a falošné aplikácie – ako sa im vyhnúť.'],
        ['adjustments', 'Bezpečnosť zariadení', 'Aktualizácie, zálohy, verejné Wi-Fi a zabezpečenie mobilu či počítača.'],
        ['squares', 'Sociálne siete', 'Súkromie profilu, bezpečné zdieľanie a čo nezverejňovať o sebe ani o druhých.'],
        ['bell', 'Kyberšikana', 'Ako ju rozpoznať, ako sa brániť a kde hľadať pomoc.'],
    ];

    $audiences = [
        ['building', 'Pre firmy', 'Správa organizácie', 'Celá firma na jednom mieste, bez tabuliek a ručného sledovania.', ['Oddelenia a zamestnanci', 'Hromadný import z CSV', 'Pozvánky e-mailom']],
        ['book', 'Pre školiteľov', 'Kurzy a testy', 'Vlastný obsah aj hotové témy, vyhodnotenie prebieha samo.', ['Kapitoly a študijné materiály', 'Testy so 6 typmi otázok', 'AI návrhy otázok z materiálov']],
        ['trophy', 'Pre zamestnancov', 'Učenie, ktoré nezdržuje', 'Krátke kroky, okamžitá spätná väzba a doklad o absolvovaní.', ['Kurzy krok za krokom', 'Body, levely a odznaky', 'Certifikát s overením cez QR']],
    ];

    $steps = [
        ['Založenie organizácie', 'Administrátor firmy dostane prístup a pridá školiteľov, zamestnancov a oddelenia.'],
        ['Príprava kurzu', 'Použijete hotový kurz alebo si vytvoríte vlastný – s materiálmi a testami.'],
        ['Vzdelávanie', 'Zamestnanci prechádzajú kapitoly, riešia testy a hneď vidia výsledok aj vysvetlenie.'],
        ['Vyhodnotenie', 'Vstupný a výstupný test ukáže pokrok a prehľad, kto má povinný kurz splnený.'],
    ];

    $features = [
        ['check-circle', 'Vstupný a výstupný test na meranie pokroku'],
        ['sparkles', 'Automatické vyhodnotenie všetkých typov otázok'],
        ['badge', 'Certifikáty v PDF s QR overením'],
        ['clock', 'Náhodné poradie otázok a časový limit'],
        ['bell', 'Notifikácie o nových testoch a termínoch'],
        ['squares', 'Analytika úspešnosti podľa tém'],
        ['mail', 'Pozvánky pre zamestnancov e-mailom'],
        ['users', 'Oznámenia pre celé oddelenie alebo tím'],
        ['lock', 'Audit a ochrana osobných údajov'],
    ];

    $primary = 'inline-flex items-center justify-center gap-2 rounded-full bg-accent px-6 py-3 font-semibold text-white shadow-lg shadow-accent/25 transition hover:-translate-y-0.5 hover:bg-blue-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
    $eyebrow = 'text-sm font-semibold tracking-widest uppercase';
    $heading = 'mt-3 text-3xl font-bold tracking-tight text-balance sm:text-4xl lg:text-5xl';
@endphp
<!DOCTYPE html>
<html lang="sk" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('CYSA – online vzdelávacia platforma kybernetickej bezpečnosti pre firmy a organizácie. Kurzy, testy a certifikáty pre zamestnancov – phishing, heslá, GDPR a ďalšie základy.') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#081120">
    <title>{{ config('app.name') }} · {{ __('Kybernetická bezpečnosť pre firmy a organizácie') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-white font-sans text-slate-900 antialiased">
    <a href="#obsah" class="sr-only z-50 rounded bg-white px-4 py-2 focus:not-sr-only focus:fixed focus:top-2 focus:left-2">{{ __('Preskočiť na obsah') }}</a>

    <header class="fixed inset-x-0 top-0 z-40 border-b transition duration-300"
            x-data="{ open: false, scrolled: false }"
            x-init="scrolled = window.scrollY > 16"
            @scroll.window="scrolled = window.scrollY > 16"
            @keydown.escape.window="open = false"
            :class="scrolled || open ? 'border-white/10 bg-brand-950/90 backdrop-blur-lg' : 'border-transparent'">
        <nav class="mx-auto flex h-18 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8" aria-label="{{ __('Hlavná navigácia') }}">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-white">
                <span class="flex size-9 items-center justify-center rounded-xl bg-accent"><x-icon name="shield" class="size-5" /></span>
                <span class="text-xl font-bold tracking-tight">{{ config('app.name') }}</span>
            </a>

            <ul class="hidden items-center gap-8 text-sm font-medium text-slate-300 lg:flex">
                @foreach ($nav as $anchor => $label)
                    <li><a href="#{{ $anchor }}" class="transition hover:text-white">{{ __($label) }}</a></li>
                @endforeach
            </ul>

            <div class="flex items-center gap-2">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-brand-900 transition hover:bg-brand-100">
                    {{ auth()->check() ? __('Do aplikácie') : __('Prihlásenie') }}<x-icon name="chevron-right" class="size-4" />
                </a>
                <button type="button" class="rounded-lg p-2 text-white hover:bg-white/10 lg:hidden" @click="open = ! open" :aria-expanded="open" aria-controls="mobile-menu">
                    <span class="sr-only">{{ __('Menu') }}</span>
                    <x-icon name="menu" class="size-6" />
                </button>
            </div>
        </nav>

        <div id="mobile-menu" x-show="open" x-cloak x-transition class="border-t border-white/10 px-4 py-4 lg:hidden" @click="open = false">
            <ul class="flex flex-col gap-1 font-medium text-slate-200">
                @foreach ($nav as $anchor => $label)
                    <li><a href="#{{ $anchor }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">{{ __($label) }}</a></li>
                @endforeach
                <li><a href="{{ route('certificates.verify') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10">{{ __('Overiť certifikát') }}</a></li>
            </ul>
        </div>
    </header>

    <main id="obsah">
        {{-- Hero --}}
        <section class="relative isolate overflow-hidden bg-brand-950 pt-32 pb-20 text-white sm:pt-40 lg:pb-28">
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <div class="absolute inset-0 bg-[linear-gradient(to_right,rgb(255_255_255/0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgb(255_255_255/0.05)_1px,transparent_1px)] bg-size-[3.5rem_3.5rem] mask-b-from-20%"></div>
                <div class="absolute -top-48 right-0 size-[44rem] rounded-full bg-accent/25 blur-[140px]"></div>
                <div class="absolute bottom-0 -left-40 size-[32rem] rounded-full bg-brand-500/30 blur-[120px]"></div>
            </div>

            <div class="mx-auto grid max-w-7xl items-center gap-16 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
                <div>
                    <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-1.5 text-sm text-slate-200">
                        <span class="size-2 rounded-full bg-emerald-400" aria-hidden="true"></span>{{ __('Vzdelávacia platforma pre firmy a organizácie') }}
                    </p>
                    <h1 class="mt-6 text-4xl leading-[1.1] font-bold tracking-tight text-balance sm:text-5xl xl:text-6xl">
                        {{ __('Z vašich zamestnancov') }}
                        <span class="bg-gradient-to-r from-accent to-cyan-300 bg-clip-text text-transparent">{{ __('prvá línia obrany') }}</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                        {{ __('Online kurzy kybernetickej bezpečnosti, testy s okamžitým vyhodnotením a certifikáty. Vedenie vidí, kto má školenie splnené a kde má tím medzery.') }}
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="#kontakt" class="{{ $primary }}">{{ __('Chcem ukážku') }}<x-icon name="chevron-right" class="size-4" /></a>
                        <a href="#kurzy" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/20 px-6 py-3 font-semibold text-white transition hover:bg-white/10">{{ __('Pozrieť témy kurzov') }}</a>
                    </div>

                    <ul class="mt-10 flex flex-wrap gap-x-6 gap-y-3 text-sm text-slate-300">
                        @foreach (['Certifikát s QR overením', 'Funguje na mobile aj počítači', 'Ochrana osobných údajov'] as $point)
                            <li class="flex items-center gap-2"><x-icon name="check-circle" class="size-5 text-emerald-400" />{{ __($point) }}</li>
                        @endforeach
                    </ul>
                </div>

                {{-- Illustration of the management overview, with sample data --}}
                <div class="relative mx-auto w-full max-w-lg lg:max-w-none" aria-hidden="true">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-2 shadow-2xl shadow-black/40 backdrop-blur">
                        <div class="rounded-2xl bg-white p-5 text-slate-900 sm:p-6">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold">{{ __('Prehľad firmy') }}</p>
                                    <p class="text-xs text-slate-500">{{ __('Ukážkové údaje') }}</p>
                                </div>
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ __('Povinné školenie') }}</span>
                            </div>

                            <div class="mt-5 grid grid-cols-3 gap-3">
                                @foreach ([['86 %', 'splnený kurz'], ['+31', 'bodov zlepšenie'], ['42', 'certifikátov']] as [$value, $label])
                                    <div class="rounded-xl bg-slate-50 p-3">
                                        <p class="text-xl font-bold text-brand-700 sm:text-2xl">{{ $value }}</p>
                                        <p class="mt-0.5 text-xs leading-4 text-slate-500">{{ __($label) }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <p class="mt-6 text-xs font-semibold tracking-wider text-slate-500 uppercase">{{ __('Splnenie podľa oddelení') }}</p>
                            <div class="mt-3 flex flex-col gap-3">
                                @foreach ([['IT', 'w-[96%]', '96 %'], ['Účtovníctvo', 'w-[88%]', '88 %'], ['Obchod', 'w-[72%]', '72 %'], ['Výroba', 'w-[54%]', '54 %']] as [$department, $width, $value])
                                    <div class="grid grid-cols-[6.5rem_1fr_2.75rem] items-center gap-3 text-sm">
                                        <span class="text-slate-700">{{ __($department) }}</span>
                                        <span class="h-2 rounded-full bg-slate-100"><span class="block h-2 rounded-full bg-gradient-to-r from-brand-500 to-accent {{ $width }}"></span></span>
                                        <span class="text-right font-semibold tabular-nums">{{ $value }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-16 -left-3 hidden items-center gap-3 rounded-2xl bg-white p-4 text-slate-900 shadow-2xl sm:flex lg:-left-10">
                        <span class="rounded-xl bg-amber-100 p-2.5 text-amber-600"><x-icon name="alert" class="size-6" /></span>
                        <span>
                            <span class="block text-sm font-bold">{{ __('Podozrivý e-mail?') }}</span>
                            <span class="block text-xs text-slate-500">{{ __('Váš tím ho spozná.') }}</span>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Audiences --}}
        <section id="sluzby" class="mx-auto max-w-7xl scroll-mt-16 px-4 py-24 sm:px-6 lg:px-8 lg:py-32" aria-labelledby="sluzby-nadpis">
            <div class="max-w-2xl">
                <p class="{{ $eyebrow }} text-accent">{{ __('Pre koho je CYSA') }}</p>
                <h2 id="sluzby-nadpis" class="{{ $heading }}">{{ __('Jedna platforma pre celú organizáciu') }}</h2>
                <p class="mt-5 text-lg text-slate-600">{{ __('Vedenie má prehľad, školitelia nástroje a zamestnanci jasnú cestu od prvej kapitoly po certifikát.') }}</p>
            </div>

            <div class="mt-14 grid gap-6 lg:grid-cols-3">
                @foreach ($audiences as [$icon, $audience, $title, $text, $items])
                    <article class="group flex flex-col rounded-3xl border border-slate-200 bg-gradient-to-b from-slate-50 to-white p-8 transition hover:-translate-y-1 hover:border-brand-200 hover:shadow-2xl hover:shadow-brand-900/10">
                        <span class="flex size-13 items-center justify-center rounded-2xl bg-brand-600 text-white transition group-hover:bg-accent"><x-icon :name="$icon" class="size-6" /></span>
                        <p class="mt-7 text-xs font-bold tracking-widest text-accent uppercase">{{ __($audience) }}</p>
                        <h3 class="mt-2 text-2xl font-bold tracking-tight">{{ __($title) }}</h3>
                        <p class="mt-3 text-slate-600">{{ __($text) }}</p>
                        <ul class="mt-7 flex flex-col gap-3 border-t border-slate-200 pt-7 text-sm font-medium text-slate-700">
                            @foreach ($items as $item)
                                <li class="flex items-center gap-3"><x-icon name="check-circle" class="size-5 text-accent" />{{ __($item) }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- How it works --}}
        <section id="ako-to-funguje" class="scroll-mt-16 bg-slate-50 py-24 lg:py-32" aria-labelledby="postup-nadpis">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="{{ $eyebrow }} text-accent">{{ __('Ako to funguje') }}</p>
                    <h2 id="postup-nadpis" class="{{ $heading }}">{{ __('Od registrácie po certifikát v štyroch krokoch') }}</h2>
                </div>

                <ol class="mt-16 grid gap-10 md:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                    @foreach ($steps as [$title, $text])
                        <li class="relative">
                            @unless ($loop->last)
                                <span class="absolute top-6 right-0 left-16 hidden h-px bg-gradient-to-r from-brand-200 to-transparent lg:block" aria-hidden="true"></span>
                            @endunless
                            <span class="flex size-12 items-center justify-center rounded-2xl border border-brand-100 bg-white text-lg font-bold text-brand-600 shadow-sm">{{ $loop->iteration }}</span>
                            <h3 class="mt-6 text-lg font-bold">{{ __($title) }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">{{ __($text) }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- Course topics --}}
        <section id="kurzy" class="mx-auto max-w-7xl scroll-mt-16 px-4 py-24 sm:px-6 lg:px-8 lg:py-32" aria-labelledby="kurzy-nadpis">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <p class="{{ $eyebrow }} text-accent">{{ __('Kurzy') }}</p>
                    <h2 id="kurzy-nadpis" class="{{ $heading }}">{{ __('Aké kurzy u nás nájdete') }}</h2>
                </div>
                <p class="max-w-md text-slate-600">{{ __('Každá téma obsahuje výklad, študijné materiály a krátke testy s vysvetlením správnych odpovedí. Školitelia si môžu vytvárať aj vlastné kurzy.') }}</p>
            </div>

            <ul class="mt-14 grid gap-px overflow-hidden rounded-3xl border border-slate-200 bg-slate-200 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($topics as [$icon, $title, $text])
                    <li class="group bg-white p-7 transition hover:bg-brand-50">
                        <span class="inline-flex rounded-xl bg-brand-50 p-3 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white"><x-icon :name="$icon" class="size-6" /></span>
                        <h3 class="mt-5 font-bold">{{ __($title) }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ __($text) }}</p>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- About and features --}}
        <section id="o-nas" class="relative isolate scroll-mt-16 overflow-hidden bg-brand-950 py-24 text-white lg:py-32" aria-labelledby="o-nas-nadpis">
            <div class="pointer-events-none absolute -top-40 left-1/3 -z-10 size-[36rem] rounded-full bg-accent/15 blur-[130px]" aria-hidden="true"></div>

            <div class="mx-auto grid max-w-7xl gap-16 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
                <div>
                    <p class="{{ $eyebrow }} text-accent">{{ __('O nás') }}</p>
                    <h2 id="o-nas-nadpis" class="{{ $heading }}">{{ __('Bezpečnosť nie je len vec IT oddelenia') }}</h2>
                    <p class="mt-6 text-lg leading-8 text-slate-300">
                        {{ __('CYSA pomáha firmám a organizáciám vzdelávať zamestnancov v kybernetickej bezpečnosti. Kurzy sa zameriavajú na situácie, s ktorými sa ľudia stretávajú pri každodennej práci.') }}
                    </p>
                    <p class="mt-4 leading-7 text-slate-400">
                        {{ __('Naším cieľom je, aby sa bezpečné správanie na internete učilo prakticky, na príkladoch z praxe – a aby firma vedela zmerať, čo sa zamestnanci naozaj naučili.') }}
                    </p>

                    <dl class="mt-10 grid grid-cols-2 gap-px overflow-hidden rounded-2xl bg-white/10">
                        @foreach ([['8', 'tém kybernetickej bezpečnosti'], ['6', 'typov otázok v testoch'], ['24/7', 'prístup z počítača aj mobilu'], ['GDPR', 'bezpečné spracovanie údajov']] as [$value, $label])
                            <div class="flex flex-col bg-brand-950 p-6">
                                <dt class="text-sm text-slate-400">{{ __($label) }}</dt>
                                <dd class="order-first text-3xl font-bold text-white">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-8 sm:p-10">
                    <h3 class="text-xl font-bold">{{ __('Všetko, čo vaša firma potrebuje, na jednom mieste') }}</h3>
                    <ul class="mt-6 divide-y divide-white/10">
                        @foreach ($features as [$icon, $feature])
                            <li class="flex items-center gap-4 py-3.5 text-slate-200"><x-icon :name="$icon" class="size-5 text-accent" />{{ __($feature) }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- Contact --}}
        <section id="kontakt" class="scroll-mt-16 bg-slate-50 py-24 lg:py-32" aria-labelledby="kontakt-nadpis">
            <div class="mx-auto grid max-w-7xl items-start gap-14 px-4 sm:px-6 lg:grid-cols-5 lg:px-8">
                <div class="lg:col-span-2">
                    <p class="{{ $eyebrow }} text-accent">{{ __('Kontakt') }}</p>
                    <h2 id="kontakt-nadpis" class="{{ $heading }}">{{ __('Máte záujem alebo otázku?') }}</h2>
                    <p class="mt-5 text-lg leading-8 text-slate-600">{{ __('Chcete platformu vyskúšať vo vašej firme alebo máte otázku ku kurzom? Napíšte nám – ozveme sa čo najskôr.') }}</p>

                    <ul class="mt-10 flex flex-col gap-4">
                        @if (config('cysa.contact_email'))
                            <li>
                                <a href="mailto:{{ config('cysa.contact_email') }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-brand-200 hover:shadow-lg">
                                    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-brand-600 text-white transition group-hover:bg-accent"><x-icon name="mail" class="size-5" /></span>
                                    <span class="min-w-0">
                                        <span class="block text-xs font-semibold tracking-wider text-slate-500 uppercase">{{ __('E-mail') }}</span>
                                        <span class="block font-semibold break-words">{{ config('cysa.contact_email') }}</span>
                                    </span>
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('certificates.verify') }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-brand-200 hover:shadow-lg">
                                <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-brand-600 text-white transition group-hover:bg-accent"><x-icon name="badge" class="size-5" /></span>
                                <span>
                                    <span class="block text-xs font-semibold tracking-wider text-slate-500 uppercase">{{ __('Certifikáty') }}</span>
                                    <span class="block font-semibold">{{ __('Overenie certifikátu') }}</span>
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-brand-900/5 sm:p-10 lg:col-span-3">
                    @if (session('contact_sent'))
                        <div class="flex flex-col items-center py-12 text-center" role="status">
                            <span class="rounded-full bg-emerald-50 p-4 text-emerald-600"><x-icon name="check" class="size-8" /></span>
                            <p class="mt-5 text-xl font-bold">{{ __('Ďakujeme, správa bola odoslaná.') }}</p>
                            <p class="mt-1 text-slate-600">{{ __('Ozveme sa vám čo najskôr.') }}</p>
                        </div>
                    @else
                        <h3 class="text-xl font-bold">{{ __('Napíšte nám') }}</h3>
                        <p class="mt-1 mb-7 text-sm text-slate-500">{{ __('Polia označené ako nepovinné nemusíte vypĺňať.') }}</p>
                        @if (session('error'))
                            <p class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">{{ session('error') }}</p>
                        @endif
                        <form method="POST" action="{{ route('contact.store') }}" class="grid gap-5 sm:grid-cols-2">
                            @csrf
                            {{-- Honeypot for bots - hidden from people and screen readers --}}
                            <div class="hidden" aria-hidden="true">
                                <label for="website">Website</label>
                                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                            </div>

                            <x-form.input name="name" :label="__('Meno a priezvisko')" required maxlength="100" autocomplete="name" />
                            <x-form.input name="email" type="email" :label="__('E-mail')" required maxlength="255" autocomplete="email" />
                            <x-form.input name="organization" :label="__('Firma / organizácia (nepovinné)')" maxlength="150" autocomplete="organization" />
                            <x-form.select name="subject" :label="__('Téma')" :options="collect($subjects)->map(fn ($label) => __($label))->all()" required />
                            <div class="sm:col-span-2">
                                <x-form.textarea name="message" :label="__('Správa')" rows="5" required maxlength="3000" />
                            </div>
                            <div class="sm:col-span-2">
                                <x-form.checkbox name="consent" :label="__('Súhlasím so spracovaním uvedených údajov na účel odpovede na moju správu.')" />
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" class="{{ $primary }} w-full">{{ __('Odoslať správu') }}<x-icon name="chevron-right" class="size-4" /></button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-brand-950 text-sm text-slate-400">
        <div class="mx-auto max-w-7xl px-4 pt-16 pb-8 sm:px-6 lg:px-8">
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-white">
                        <span class="flex size-9 items-center justify-center rounded-xl bg-accent"><x-icon name="shield" class="size-5" /></span>
                        <span class="text-xl font-bold tracking-tight">{{ config('app.name') }}</span>
                    </a>
                    <p class="mt-5 max-w-sm leading-6">{{ __('Online vzdelávacia platforma kybernetickej bezpečnosti pre firmy a organizácie. Kurzy, testy a certifikáty pre zamestnancov na jednom mieste.') }}</p>
                </div>

                <nav class="lg:col-span-2" aria-labelledby="footer-platforma">
                    <h2 id="footer-platforma" class="font-semibold text-white">{{ __('Platforma') }}</h2>
                    <ul class="mt-4 flex flex-col gap-3">
                        @foreach ($nav as $anchor => $label)
                            <li><a href="#{{ $anchor }}" class="transition hover:text-white">{{ __($label) }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <nav class="lg:col-span-3" aria-labelledby="footer-kurzy">
                    <h2 id="footer-kurzy" class="font-semibold text-white">{{ __('Témy kurzov') }}</h2>
                    <ul class="mt-4 flex flex-col gap-3">
                        @foreach (array_slice($topics, 0, 5) as [$icon, $title])
                            <li><a href="#kurzy" class="transition hover:text-white">{{ __($title) }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="lg:col-span-2">
                    <h2 class="font-semibold text-white">{{ __('Prístup') }}</h2>
                    <ul class="mt-4 flex flex-col gap-3">
                        <li><a href="{{ route('login') }}" class="transition hover:text-white">{{ __('Prihlásenie') }}</a></li>
                        <li><a href="{{ route('certificates.verify') }}" class="transition hover:text-white">{{ __('Overiť certifikát') }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-7 sm:flex-row">
                <p>© {{ now()->year }} {{ config('app.name') }} · {{ __('Kybernetická bezpečnosť pre firmy a organizácie') }}</p>
                <a href="#obsah" class="inline-flex items-center gap-2 font-semibold transition hover:text-white"><x-icon name="arrow-up" class="size-4" />{{ __('Späť hore') }}</a>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

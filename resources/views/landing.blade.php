@php
    $nav = ['sluzby' => 'Pre koho', 'kurzy' => 'Kurzy', 'ako-to-funguje' => 'Ako to funguje', 'o-nas' => 'O nás', 'kontakt' => 'Kontakt'];

    $topics = [
        ['Phishing', 'Rozpoznanie podvodných e-mailov, SMS a falošných stránok, ktoré lákajú heslá a peniaze.'],
        ['Heslá a autentifikácia', 'Ako vytvoriť silné heslo, prečo používať správcu hesiel a dvojfaktorové overenie.'],
        ['Sociálne inžinierstvo', 'Triky útočníkov, ktorí zneužívajú dôveru, strach alebo ochotu pomôcť.'],
        ['Osobné údaje a GDPR', 'Čo sú osobné údaje, aké práva máme a ako s údajmi zaobchádzať.'],
        ['Malvér a podvodné aplikácie', 'Vírusy, ransomvér a falošné aplikácie – ako sa im vyhnúť.'],
        ['Bezpečnosť zariadení', 'Aktualizácie, zálohy, verejné Wi-Fi a zabezpečenie mobilu či počítača.'],
        ['Sociálne siete', 'Súkromie profilu, bezpečné zdieľanie a čo nezverejňovať o sebe ani o druhých.'],
        ['Kyberšikana', 'Ako ju rozpoznať, ako sa brániť a kde hľadať pomoc.'],
    ];

    $audiences = [
        ['Firmám', 'Oddelenia a zamestnanci na jednom mieste, hromadný import z CSV, pozvánky e-mailom a prehľad, kto má povinný kurz splnený.'],
        ['Školiteľom', 'Vlastné kurzy s materiálmi, testy so šiestimi typmi otázok, AI návrhy otázok z vašich podkladov a analytika úspešnosti.'],
        ['Zamestnancom', 'Krátke kapitoly, okamžité vyhodnotenie s vysvetlením, body a odznaky a certifikát, ktorý sa dá overiť cez QR kód.'],
    ];

    $steps = [
        ['Založíme vám organizáciu', 'Administrátor firmy dostane prístup a pridá školiteľov, zamestnancov a oddelenia.'],
        ['Pripravíte kurz', 'Použijete hotový alebo si vytvoríte vlastný – s materiálmi a testami.'],
        ['Tím sa učí', 'Zamestnanci prechádzajú kapitoly, riešia testy a hneď vidia výsledok.'],
        ['Meriate pokrok', 'Vstupný a výstupný test ukáže, čo sa ľudia naozaj naučili.'],
    ];

    $features = [
        'Vstupný a výstupný test na meranie pokroku', 'Automatické vyhodnotenie všetkých typov otázok', 'Certifikáty v PDF s QR overením',
        'Náhodné poradie otázok a časový limit', 'Notifikácie o nových testoch a termínoch', 'Analytika úspešnosti podľa tém',
        'Pozvánky pre zamestnancov e-mailom', 'Oznámenia pre celé oddelenie alebo tím', 'Audit a ochrana osobných údajov',
    ];

    $primary = 'inline-flex items-center justify-center gap-3 bg-accent px-7 py-4 font-semibold text-white transition hover:bg-white hover:text-brand-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent';
    $heading = 'font-display text-4xl font-bold tracking-tight text-balance text-brand-900 sm:text-5xl lg:text-6xl';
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
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/hero.js'])
    @livewireStyles
</head>
<body class="bg-white font-sans text-slate-900 antialiased">
    <a href="#obsah" class="sr-only z-50 bg-white px-4 py-2 focus:not-sr-only focus:fixed focus:top-2 focus:left-2">{{ __('Preskočiť na obsah') }}</a>

    <header class="fixed inset-x-0 top-0 z-40 transition duration-300"
            x-data="{ open: false, scrolled: false }"
            x-init="scrolled = window.scrollY > 16"
            @scroll.window="scrolled = window.scrollY > 16"
            @keydown.escape.window="open = false"
            :class="(scrolled || open) && 'bg-brand-950/90 backdrop-blur-md'">
        <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8" aria-label="{{ __('Hlavná navigácia') }}">
            <a href="{{ route('home') }}" class="text-white"><x-logo class="h-6" /></a>

            <ul class="hidden items-center gap-9 text-sm font-medium text-slate-300 lg:flex">
                @foreach ($nav as $anchor => $label)
                    <li><a href="#{{ $anchor }}" class="border-b border-transparent py-1 transition hover:border-accent hover:text-white">{{ __($label) }}</a></li>
                @endforeach
            </ul>

            <div class="flex items-center gap-3">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="border border-white/30 px-5 py-2.5 text-sm font-semibold text-white transition hover:border-white hover:bg-white hover:text-brand-900">
                    {{ auth()->check() ? __('Do aplikácie') : __('Prihlásenie') }}
                </a>
                <button type="button" class="p-2 text-white lg:hidden" @click="open = ! open" :aria-expanded="open" aria-controls="mobile-menu">
                    <span class="sr-only">{{ __('Menu') }}</span>
                    <x-icon name="menu" class="size-6" />
                </button>
            </div>
        </nav>

        <div id="mobile-menu" x-show="open" x-cloak x-transition class="border-t border-white/10 px-5 py-4 lg:hidden" @click="open = false">
            <ul class="flex flex-col font-medium text-slate-200">
                @foreach ($nav as $anchor => $label)
                    <li><a href="#{{ $anchor }}" class="block py-2.5">{{ __($label) }}</a></li>
                @endforeach
                <li><a href="{{ route('certificates.verify') }}" class="block py-2.5">{{ __('Overiť certifikát') }}</a></li>
            </ul>
        </div>
    </header>

    <main id="obsah">
        {{-- Hero --}}
        <section class="relative isolate flex min-h-[min(100svh,58rem)] items-center overflow-hidden bg-brand-950 pt-28 pb-20 text-white">
            <canvas data-hero-canvas class="absolute inset-0 -z-10 size-full" aria-hidden="true"></canvas>

            <div class="mx-auto grid w-full max-w-7xl items-center gap-16 px-5 sm:px-8 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-7">
                    <h1 class="font-display text-5xl leading-[1.02] font-bold tracking-tight sm:text-7xl xl:text-[5.5rem]">
                        <span class="rise block">{{ __('Útočníkovi') }}</span>
                        <span class="rise block [--delay:.12s]">{{ __('stačí jeden klik.') }}</span>
                        <span class="rise block text-slate-500 [--delay:.35s]">{{ __('Naučte tím,') }}</span>
                        <span class="rise block text-slate-500 [--delay:.47s]">{{ __('ktorý neklikne.') }}</span>
                    </h1>
                    <p class="rise mt-8 max-w-lg text-lg leading-8 text-slate-300 [--delay:.65s]">
                        {{ __('Kurzy kybernetickej bezpečnosti pre firmy a organizácie. S testami, certifikátmi a prehľadom, kto má školenie za sebou.') }}
                    </p>
                    <div class="rise mt-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:gap-8 [--delay:.8s]">
                        <a href="#kontakt" class="{{ $primary }}">{{ __('Chcem ukážku') }}<x-icon name="chevron-right" class="size-4" /></a>
                        <a href="#kurzy" class="self-start border-b border-white/40 py-1 font-semibold transition hover:border-accent sm:self-center">{{ __('Pozrieť témy kurzov') }}</a>
                    </div>
                </div>

                {{-- Animated example: a phishing e-mail being taken apart --}}
                <div class="rise relative mx-auto w-full max-w-md lg:col-span-5 lg:max-w-none [--delay:.5s]" role="img" aria-label="{{ __('Ukážka phishingového e-mailu s vyznačenými varovnými znakmi: podozrivý odosielateľ, nátlak a falošný odkaz.') }}">
                    <div class="relative bg-white text-slate-800 shadow-[0_40px_90px_-20px_rgb(0_0_0/0.7)] lg:rotate-1" aria-hidden="true">
                        <div class="scanner pointer-events-none absolute inset-x-0 z-10 h-0.5 bg-accent shadow-[0_0_24px_6px_rgb(58_153_249/0.55)]"></div>

                        <div class="border-b border-slate-200 px-6 py-4">
                            <p class="text-xs text-slate-400">{{ __('Od') }}</p>
                            <p class="mt-0.5 text-sm font-medium">{{ __('Vaša banka') }} &lt;<span class="flag [--delay:0s]">podpora@banka-0verenie.example</span>&gt;</p>
                            <p class="mt-3 text-lg font-semibold">{{ __('Váš účet bude zablokovaný') }}</p>
                        </div>

                        <div class="px-6 pt-5 pb-8 text-sm leading-7">
                            <p>{{ __('Vážený klient,') }}</p>
                            <p class="mt-2">{{ __('zaznamenali sme neobvyklú aktivitu. Ak svoj účet') }} <span class="flag [--delay:1.1s]">{{ __('neoveríte do 2 hodín') }}</span>{{ __(', natrvalo ho zablokujeme.') }}</p>
                            <p class="mt-5"><span class="inline-block bg-brand-600 px-5 py-2.5 font-semibold text-white">{{ __('Overiť účet') }}</span></p>
                            <p class="mt-2 truncate font-mono text-xs text-slate-500"><span class="flag [--delay:2.2s]">http://203.0.113.7/prihlasenie</span></p>
                        </div>

                        <p class="stamp font-display absolute right-5 bottom-6 border-4 border-rose-500 bg-white/90 px-4 py-1 text-2xl font-bold tracking-widest text-rose-500">PHISHING</p>
                    </div>

                    <ul class="mt-6 flex flex-col gap-2 text-sm text-slate-300" aria-hidden="true">
                        @foreach (['Adresa odosielateľa sa iba tvári ako banka', 'Nátlak: „konajte hneď“', 'Odkaz vedie na cudziu adresu'] as $note)
                            <li class="note flex items-center gap-3" style="--delay: {{ $loop->index * 1.1 }}s">
                                <span class="font-display flex size-6 items-center justify-center bg-rose-500 text-xs font-bold text-white">{{ $loop->iteration }}</span>{{ __($note) }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- Audiences --}}
        <section id="sluzby" class="mx-auto max-w-7xl scroll-mt-20 px-5 py-24 sm:px-8 lg:py-36" aria-labelledby="sluzby-nadpis">
            <h2 id="sluzby-nadpis" class="{{ $heading }} max-w-3xl">{{ __('Jedna platforma, tri pohľady na bezpečnosť') }}</h2>

            <dl class="mt-16 border-t-2 border-brand-900">
                @foreach ($audiences as [$audience, $text])
                    <div class="group grid gap-4 border-b border-slate-200 py-10 transition md:grid-cols-12 md:items-baseline">
                        <dt class="font-display text-3xl font-bold text-brand-900 transition group-hover:text-accent md:col-span-5 lg:text-4xl">{{ __($audience) }}</dt>
                        <dd class="max-w-2xl text-lg leading-8 text-slate-600 md:col-span-7">{{ __($text) }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        {{-- Course topics: hovering or focusing a row reveals its description --}}
        <section id="kurzy" class="scroll-mt-20 bg-brand-50 py-24 lg:py-36" aria-labelledby="kurzy-nadpis">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <div class="lg:sticky lg:top-32">
                        <h2 id="kurzy-nadpis" class="{{ $heading }}">{{ __('Čo sa váš tím naučí') }}</h2>
                        <p class="mt-6 max-w-sm leading-7 text-slate-600">{{ __('Každá téma má výklad, študijné materiály a krátke testy s vysvetlením správnych odpovedí. Vlastné kurzy si môžete vytvoriť tiež.') }}</p>
                    </div>
                </div>

                <ul class="border-t border-brand-200 lg:col-span-8">
                    @foreach ($topics as [$title, $text])
                        <li class="group border-b border-brand-200 py-7 transition-colors hover:bg-white sm:px-6">
                            <div class="flex items-baseline gap-5 sm:gap-8">
                                <span class="font-display text-sm font-bold text-accent tabular-nums">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div>
                                    <h3 class="font-display text-2xl font-semibold text-brand-900 transition group-hover:translate-x-2 sm:text-3xl">{{ __($title) }}</h3>
                                    <p class="mt-2 max-w-xl text-slate-600">{{ __($text) }}</p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- How it works --}}
        <section id="ako-to-funguje" class="mx-auto max-w-7xl scroll-mt-20 px-5 py-24 sm:px-8 lg:py-36" aria-labelledby="postup-nadpis">
            <h2 id="postup-nadpis" class="{{ $heading }}">{{ __('Ako to funguje') }}</h2>

            <ol class="mt-16 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as [$title, $text])
                    <li class="border-t-2 border-brand-900 pt-6">
                        <span class="font-display block text-7xl leading-none font-bold text-brand-200">{{ $loop->iteration }}</span>
                        <h3 class="mt-6 text-lg font-semibold text-brand-900">{{ __($title) }}</h3>
                        <p class="mt-2 leading-7 text-slate-600">{{ __($text) }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- About and features, on the light brand circles of the original design --}}
        <section id="o-nas" class="relative isolate scroll-mt-20 overflow-hidden bg-slate-100 py-24 lg:py-36" aria-labelledby="o-nas-nadpis">
            <div class="pointer-events-none absolute -top-64 -right-64 -z-10 size-[56rem] rounded-full border-[7rem] border-white" aria-hidden="true"></div>

            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <h2 id="o-nas-nadpis" class="{{ $heading }} max-w-3xl">{{ __('Bezpečnosť nie je len vec IT oddelenia') }}</h2>
                <div class="mt-10 grid max-w-5xl gap-8 text-lg leading-8 text-slate-700 md:grid-cols-2">
                    <p>{{ __('CYSA pomáha firmám a organizáciám vzdelávať zamestnancov v kybernetickej bezpečnosti. Kurzy sa zameriavajú na situácie, s ktorými sa ľudia stretávajú pri každodennej práci.') }}</p>
                    <p>{{ __('Naším cieľom je, aby sa bezpečné správanie na internete učilo prakticky, na príkladoch z praxe – a aby firma vedela zmerať, čo sa zamestnanci naozaj naučili.') }}</p>
                </div>

                <ul class="mt-16 grid gap-x-10 border-t border-slate-300 pt-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($features as $feature)
                        <li class="flex items-center gap-4 border-b border-slate-300 py-4 font-medium text-brand-900">
                            <span class="size-2 shrink-0 bg-accent" aria-hidden="true"></span>{{ __($feature) }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- Contact --}}
        <section id="kontakt" class="scroll-mt-20 bg-brand-600 py-24 text-white lg:py-36" aria-labelledby="kontakt-nadpis">
            <div class="mx-auto grid max-w-7xl items-start gap-14 px-5 sm:px-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <h2 id="kontakt-nadpis" class="font-display text-4xl font-bold tracking-tight text-balance sm:text-5xl lg:text-6xl">{{ __('Ukážeme vám to naživo') }}</h2>
                    <p class="mt-6 max-w-md text-lg leading-8 text-brand-100">{{ __('Chcete platformu vyskúšať vo vašej firme alebo máte otázku ku kurzom? Napíšte nám – ozveme sa čo najskôr.') }}</p>

                    <ul class="mt-12 border-t border-white/20">
                        @if (config('cysa.contact_email'))
                            <li class="border-b border-white/20 py-4">
                                <a href="mailto:{{ config('cysa.contact_email') }}" class="flex items-center gap-4 font-semibold break-all hover:text-accent"><x-icon name="mail" class="size-5 text-accent" />{{ config('cysa.contact_email') }}</a>
                            </li>
                        @endif
                        <li class="border-b border-white/20 py-4">
                            <a href="{{ route('certificates.verify') }}" class="flex items-center gap-4 font-semibold hover:text-accent"><x-icon name="badge" class="size-5 text-accent" />{{ __('Overenie certifikátu') }}</a>
                        </li>
                    </ul>
                </div>

                <div class="bg-white p-6 text-slate-900 shadow-2xl sm:p-10 lg:col-span-7">
                    @if (session('contact_sent'))
                        <div class="flex flex-col items-center py-12 text-center" role="status">
                            <span class="bg-emerald-50 p-4 text-emerald-600"><x-icon name="check" class="size-8" /></span>
                            <p class="mt-5 text-xl font-bold">{{ __('Ďakujeme, správa bola odoslaná.') }}</p>
                            <p class="mt-1 text-slate-600">{{ __('Ozveme sa vám čo najskôr.') }}</p>
                        </div>
                    @else
                        <h3 class="font-display text-2xl font-bold text-brand-900">{{ __('Napíšte nám') }}</h3>
                        <p class="mt-1 mb-7 text-sm text-slate-500">{{ __('Polia označené ako nepovinné nemusíte vypĺňať.') }}</p>
                        @if (session('error'))
                            <p class="mb-4 bg-red-50 p-3 text-sm text-red-700" role="alert">{{ session('error') }}</p>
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
                                <button type="submit" class="w-full bg-brand-600 px-7 py-4 font-semibold text-white transition hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">{{ __('Odoslať správu') }}</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <footer class="overflow-hidden bg-brand-950 pt-16 pb-8 text-sm text-slate-400">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="flex flex-col justify-between gap-10 md:flex-row">
                <p class="max-w-sm leading-6">{{ __('Online vzdelávacia platforma kybernetickej bezpečnosti pre firmy a organizácie.') }}</p>
                <ul class="flex flex-wrap gap-x-8 gap-y-3 font-medium text-slate-200">
                    @foreach ($nav as $anchor => $label)
                        <li><a href="#{{ $anchor }}" class="hover:text-accent">{{ __($label) }}</a></li>
                    @endforeach
                    <li><a href="{{ route('login') }}" class="hover:text-accent">{{ __('Prihlásenie') }}</a></li>
                    <li><a href="{{ route('certificates.verify') }}" class="hover:text-accent">{{ __('Overiť certifikát') }}</a></li>
                </ul>
            </div>

            <x-logo class="mt-16 h-auto w-full text-white/10" />

            <div class="mt-8 flex flex-col justify-between gap-3 border-t border-white/10 pt-6 sm:flex-row">
                <p>© {{ now()->year }} {{ config('app.name') }} · {{ __('Kybernetická bezpečnosť pre firmy a organizácie') }}</p>
                <a href="#obsah" class="font-semibold hover:text-white">{{ __('Späť hore') }} ↑</a>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

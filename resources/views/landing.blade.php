@php
    $nav = ['sluzby' => 'Služby', 'o-nas' => 'O nás', 'kurzy' => 'Kurzy', 'ako-to-funguje' => 'Ako to funguje', 'kontakt' => 'Kontakt'];

    $topics = [
        ['lock', 'Heslá a autentifikácia', 'Ako vytvoriť silné heslo, prečo používať správcu hesiel a dvojfaktorové overenie.'],
        ['alert', 'Phishing', 'Rozpoznanie podvodných e-mailov, SMS a falošných stránok, ktoré lákajú heslá a peniaze.'],
        ['users', 'Sociálne inžinierstvo', 'Triky útočníkov, ktorí zneužívajú dôveru, strach alebo ochotu pomôcť.'],
        ['squares', 'Sociálne siete', 'Súkromie profilu, bezpečné zdieľanie a čo nezverejňovať o sebe ani o druhých.'],
        ['document', 'Osobné údaje a GDPR', 'Čo sú osobné údaje, aké práva máme a ako s údajmi zaobchádzať.'],
        ['shield', 'Malvér a podvodné aplikácie', 'Vírusy, ransomvér a falošné aplikácie – ako sa im vyhnúť.'],
        ['adjustments', 'Bezpečnosť zariadení', 'Aktualizácie, zálohy, verejné Wi-Fi a zabezpečenie mobilu či počítača.'],
        ['bell', 'Kyberšikana', 'Ako ju rozpoznať, ako sa brániť a kde hľadať pomoc.'],
    ];

    $services = [
        ['building', 'Pre firmy', 'Správa organizácie', ['Oddelenia a zamestnanci na jednom mieste', 'Import zamestnancov z CSV', 'Prehľad výsledkov celej firmy', 'Bezpečné a v súlade s GDPR']],
        ['book', 'Pre školiteľov', 'Kurzy a testy', ['Kurzy, kapitoly a materiály', 'Testy so 6 typmi otázok', 'AI návrhy otázok z materiálov', 'Analytika a export výsledkov']],
        ['trophy', 'Pre zamestnancov', 'Učenie hrou', ['Kurzy krok za krokom', 'Okamžité vyhodnotenie testov', 'Body, levely a odznaky', 'Certifikát s overením cez QR']],
        ['users', 'Pre vedenie', 'Doklad o školení', ['Povinné základy: phishing, heslá, GDPR', 'Termíny a pripomienky', 'Prehľad, kto má kurz splnený', 'Certifikát ako doklad o absolvovaní']],
    ];

    $features = [
        'Vstupný a výstupný test na meranie pokroku', 'Automatické vyhodnotenie všetkých typov otázok', 'Certifikáty v PDF s QR overením',
        'Náhodné poradie otázok a časový limit', 'Notifikácie o nových testoch a termínoch', 'Analytika úspešnosti podľa tém',
        'Pozvánky pre zamestnancov e-mailom', 'Oznámenia pre celé oddelenie alebo tím', 'Audit a ochrana osobných údajov',
    ];

    $steps = [
        ['Organizácia sa zaregistruje', 'Administrátor firmy dostane prístup a pridá školiteľov, zamestnancov a oddelenia.'],
        ['Pripraví sa kurz', 'Použijete hotový kurz alebo si vytvoríte vlastný – s materiálmi a testami.'],
        ['Účastníci sa učia', 'Zamestnanci prechádzajú kapitoly, riešia testy a hneď vidia výsledok aj vysvetlenie.'],
        ['Vidíte pokrok', 'Vstupný a výstupný test ukáže, čo sa ľudia naozaj naučili, a prehľad, kto má povinný kurz splnený.'],
    ];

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
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="rounded-full bg-white/10 px-6 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 transition ring-inset hover:bg-white hover:text-brand-900">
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
                <div class="lg:col-span-6">
                    <h1 class="font-display text-5xl leading-[1.05] font-bold tracking-tight sm:text-6xl xl:text-7xl">
                        <span class="rise block [--delay:.1s]">{{ __('Kybernetická') }}</span>
                        <span class="rise block [--delay:.22s]"><span class="underline decoration-accent decoration-4 underline-offset-8">{{ __('bezpečnosť') }}</span> {{ __('pre') }}</span>
                        <span class="rise block [--delay:.34s]"><span class="underline decoration-accent decoration-4 underline-offset-8">{{ __('firmy') }}</span></span>
                    </h1>
                    <p class="rise mt-8 max-w-lg text-lg leading-8 text-slate-300 [--delay:.55s]">
                        <strong class="font-semibold text-white">{{ __('Pre zamestnancov firiem a organizácií.') }}</strong>
                        {{ __('Online kurzy kybernetickej bezpečnosti, testy s okamžitým vyhodnotením a certifikáty o absolvovaní.') }}
                    </p>
                    <div class="rise mt-10 flex flex-col gap-3 sm:flex-row sm:items-center [--delay:.7s]">
                        <a href="#kontakt" class="group inline-flex items-center justify-between gap-5 rounded-full bg-white py-2 pr-2 pl-7 font-semibold text-brand-900 shadow-[0_12px_40px_-8px_rgb(58_153_249/0.6)] transition hover:shadow-[0_16px_50px_-6px_rgb(58_153_249/0.85)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                            {{ __('Chcem ukážku') }}
                            <span class="flex size-11 items-center justify-center rounded-full bg-accent text-white transition group-hover:translate-x-0.5 group-hover:bg-brand-600"><x-icon name="chevron-right" class="size-5" /></span>
                        </a>
                        <a href="#kurzy" class="inline-flex min-h-15 items-center justify-center rounded-full px-7 font-semibold text-white ring-1 ring-white/20 backdrop-blur-sm transition ring-inset hover:bg-white/10 hover:ring-white/50 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                            {{ __('Pozrieť témy kurzov') }}
                        </a>
                    </div>
                </div>

                {{-- Animated example: the pointer heads for the button, the warning signs surface, the message is judged --}}
                <div class="rise relative mx-auto w-full max-w-lg lg:col-span-6 [--delay:.4s]" role="img" aria-label="{{ __('Ukážka phishingového e-mailu s vyznačenými varovnými znakmi: podozrivý odosielateľ, nátlak a falošný odkaz.') }}">
                    <div aria-hidden="true">
                        <div class="absolute inset-x-8 -top-4 h-24 rounded-3xl bg-white/10"></div>
                        <div class="absolute -inset-6 rounded-full bg-accent/20 blur-3xl"></div>

                        <div class="relative overflow-hidden rounded-3xl bg-white text-slate-800 shadow-[0_50px_100px_-30px_rgb(0_0_0/0.8)]">
                            <div class="scanner pointer-events-none absolute inset-x-0 z-10 h-24 -translate-y-full border-b-2 border-accent bg-gradient-to-t from-accent/20 to-transparent"></div>

                            <div class="flex items-center gap-2 border-b border-slate-100 bg-slate-50 px-5 py-3">
                                <span class="size-2.5 rounded-full bg-slate-300"></span>
                                <span class="size-2.5 rounded-full bg-slate-300"></span>
                                <span class="size-2.5 rounded-full bg-slate-300"></span>
                                <span class="ml-3 text-xs font-medium text-slate-500">{{ __('Doručená pošta') }}</span>
                            </div>

                            <div class="px-6 pt-5 sm:px-8">
                                <p class="text-xl font-bold tracking-tight">{{ __('Váš účet bude zablokovaný') }}</p>
                                <div class="mt-4 flex items-start gap-3">
                                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">VB</span>
                                    <div class="min-w-0 text-sm">
                                        <p class="font-semibold">{{ __('Vaša banka') }}</p>
                                        <p class="truncate text-slate-500"><span class="flag-1">podpora@banka-0verenie.example</span></p>
                                        <p class="appear-1 mt-1.5 text-xs font-semibold text-rose-600">↑ {{ __('Nula namiesto písmena O') }}</p>
                                    </div>
                                </div>

                                <p class="mt-4 text-sm leading-7 text-slate-600">{{ __('Zaznamenali sme neobvyklú aktivitu. Ak svoj účet') }} <span class="flag-2 text-slate-900">{{ __('neoveríte do 2 hodín') }}</span>{{ __(', natrvalo ho zablokujeme.') }}</p>
                                <p class="appear-2 mt-1 text-xs font-semibold text-rose-600">↑ {{ __('Nátlak, aby ste nepremýšľali') }}</p>

                                <div class="relative mt-5 pb-14">
                                    <span class="inline-block rounded-full bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white">{{ __('Overiť účet') }}</span>
                                    <div class="appear-3 absolute bottom-2 left-0 max-w-full rounded-lg bg-slate-900 px-3 py-1.5 text-xs text-white shadow-lg">
                                        <span class="font-mono">http://203.0.113.7/prihlasenie</span>
                                        <span class="ml-2 font-semibold text-rose-400">{{ __('cudzia adresa') }}</span>
                                    </div>
                                    <svg class="pointer-move absolute top-5 left-24 size-7 drop-shadow-md" viewBox="0 0 24 24" fill="#fff" stroke="#0d1b32" stroke-width="1.5" stroke-linejoin="round">
                                        <path d="M5 3l14 8-6.2 1.4L9.6 19z" />
                                    </svg>
                                </div>
                            </div>

                            <div class="verdict flex items-center gap-3 bg-rose-600 px-6 py-4 text-white sm:px-8">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-white/20"><x-icon name="alert" class="size-5" /></span>
                                <p class="text-sm leading-5"><span class="block font-bold">{{ __('Phishing odhalený') }}</span><span class="text-rose-100">{{ __('Tri varovné znaky. Neklikať, nahlásiť.') }}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Services --}}
        <section id="sluzby" class="mx-auto max-w-6xl scroll-mt-28 px-4 pt-20 sm:px-6" aria-labelledby="sluzby-nadpis">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-bold tracking-wider text-brand-600 uppercase">{{ __('Služby') }}</p>
                <h2 id="sluzby-nadpis" class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ __('Pre koho je CYSA') }}</h2>
                <p class="mt-4 text-lg text-slate-600">{{ __('Jedna platforma pre vedenie, školiteľov aj zamestnancov.') }}</p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($services as [$icon, $audience, $title, $items])
                    <article class="group relative flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-brand-200 hover:shadow-xl">
                        <span class="absolute inset-x-0 top-0 h-1 bg-brand-600 transition group-hover:bg-accent" aria-hidden="true"></span>

                        <span class="flex size-12 items-center justify-center rounded-xl bg-brand-600 text-white transition group-hover:bg-accent">
                            <x-icon :name="$icon" class="size-6" />
                        </span>
                        <p class="mt-5 text-xs font-bold tracking-wider text-slate-500 uppercase">{{ __($audience) }}</p>
                        <h3 class="mt-1 text-xl font-extrabold text-brand-700">{{ __($title) }}</h3>

                        <ul class="mt-5 flex flex-col gap-3 border-t border-slate-100 pt-5 text-sm text-slate-700">
                            @foreach ($items as $item)
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600">
                                        <x-icon name="check" class="size-3.5" />
                                    </span>
                                    {{ __($item) }}
                                </li>
                            @endforeach
                        </ul>

                        <a href="#kontakt" class="mt-auto inline-flex items-center gap-1 pt-6 text-sm font-semibold text-brand-600 hover:text-brand-800">
                            {{ __('Mám záujem') }}<x-icon name="chevron-right" class="size-4 transition group-hover:translate-x-1" />
                        </a>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- About --}}
        <section id="o-nas" class="mx-auto grid max-w-6xl scroll-mt-28 items-center gap-12 px-4 py-24 sm:px-6 lg:grid-cols-2" aria-labelledby="o-nas-nadpis">
            <div>
                <h2 id="o-nas-nadpis" class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ __('O nás') }}</h2>
                <p class="mt-6 text-lg text-slate-700">
                    {{ __('CYSA pomáha firmám a organizáciám vzdelávať zamestnancov v kybernetickej bezpečnosti. Kurzy sa zameriavajú na situácie, s ktorými sa ľudia stretávajú pri každodennej práci.') }}
                </p>
                <p class="mt-4 text-slate-700">
                    {{ __('Naším cieľom je, aby sa bezpečné správanie na internete učilo prakticky, na príkladoch z praxe – a aby firma vedela zmerať, čo sa zamestnanci naozaj naučili.') }}
                </p>
                <p class="mt-4 text-slate-700">
                    {{ __('Rovnaké základy – rozpoznať phishing, chrániť heslá a osobné údaje – dnes potrebuje každý zamestnanec. Preto CYSA ponúka kurzy ako povinné bezpečnostné školenie s dokladom o absolvovaní.') }}
                </p>
            </div>
            <dl class="grid grid-cols-2 gap-4">
                @foreach ([['8', 'tém kybernetickej bezpečnosti'], ['6', 'typov otázok v testoch'], ['24/7', 'prístup z počítača aj mobilu'], ['GDPR', 'bezpečné spracovanie údajov']] as [$value, $label])
                    <div class="flex flex-col rounded-2xl border border-slate-200 bg-slate-50 p-6">
                        <dt class="text-sm text-slate-600">{{ __($label) }}</dt>
                        <dd class="order-first text-3xl font-extrabold text-brand-700">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        {{-- Course topics --}}
        <section id="kurzy" class="scroll-mt-28 bg-slate-50 py-24" aria-labelledby="kurzy-nadpis">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h2 id="kurzy-nadpis" class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ __('Aké kurzy u nás nájdete') }}</h2>
                <p class="mt-3 max-w-2xl text-slate-700">{{ __('Každá téma obsahuje výklad, študijné materiály a krátke testy s vysvetlením správnych odpovedí. Firemní školitelia si môžu vytvárať vlastné kurzy.') }}</p>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($topics as [$icon, $title, $text])
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                            <span class="mb-4 inline-flex rounded-xl bg-brand-50 p-3 text-brand-600"><x-icon :name="$icon" class="size-6" /></span>
                            <h3 class="font-bold text-slate-900">{{ __($title) }}</h3>
                            <p class="mt-2 text-sm text-slate-600">{{ __($text) }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- How it works + features --}}
        <section id="ako-to-funguje" class="mx-auto max-w-6xl scroll-mt-28 px-4 py-24 sm:px-6" aria-labelledby="postup-nadpis">
            <h2 id="postup-nadpis" class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ __('Ako to funguje') }}</h2>
            <ol class="mt-10 grid gap-6 md:grid-cols-4">
                @foreach ($steps as [$title, $text])
                    <li class="relative rounded-2xl border border-slate-200 p-6">
                        <span class="flex size-10 items-center justify-center rounded-full bg-accent text-lg font-bold text-white">{{ $loop->iteration }}</span>
                        <h3 class="mt-4 font-bold text-slate-900">{{ __($title) }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ __($text) }}</p>
                    </li>
                @endforeach
            </ol>

            <h3 class="mt-20 text-2xl font-extrabold text-slate-900">{{ __('Všetko, čo vaša firma potrebuje, na jednom mieste') }}</h3>
            <ul class="mt-6 grid gap-x-8 gap-y-3 text-slate-700 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($features as $feature)
                    <li class="flex items-start gap-2"><x-icon name="check-circle" class="mt-0.5 size-5 shrink-0 text-brand-600" />{{ __($feature) }}</li>
                @endforeach
            </ul>
        </section>

        {{-- Contact --}}
        <section id="kontakt" class="relative isolate scroll-mt-28 overflow-hidden bg-brand-600 py-24 text-white" aria-labelledby="kontakt-nadpis">
            {{-- Decorative circles --}}
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <div class="absolute -top-40 -left-40 size-[32rem] rounded-full border-[5rem] border-white/5"></div>
                <div class="absolute -right-24 -bottom-48 size-[28rem] rounded-full bg-accent/20 blur-3xl"></div>
            </div>

            <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <p class="text-sm font-bold tracking-wider text-brand-200 uppercase">{{ __('Kontakt') }}</p>
                    <h2 id="kontakt-nadpis" class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ __('Máte záujem alebo otázku?') }}</h2>
                    <p class="mt-4 text-lg leading-8 text-brand-100">{{ __('Chcete platformu vyskúšať vo vašej firme alebo máte otázku ku kurzom? Napíšte nám – ozveme sa čo najskôr.') }}</p>

                    <ul class="mt-10 flex flex-col gap-4">
                        @if (config('cysa.contact_email'))
                            <li>
                                <a href="mailto:{{ config('cysa.contact_email') }}" class="group flex items-center gap-4 rounded-2xl bg-white/5 p-4 ring-1 ring-white/10 transition hover:bg-white/10">
                                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-accent text-white"><x-icon name="mail" class="size-5" /></span>
                                    <span>
                                        <span class="block text-xs font-semibold tracking-wider text-brand-200 uppercase">{{ __('E-mail') }}</span>
                                        <span class="block font-semibold group-hover:underline">{{ config('cysa.contact_email') }}</span>
                                    </span>
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('certificates.verify') }}" class="group flex items-center gap-4 rounded-2xl bg-white/5 p-4 ring-1 ring-white/10 transition hover:bg-white/10">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-accent text-white"><x-icon name="badge" class="size-5" /></span>
                                <span>
                                    <span class="block text-xs font-semibold tracking-wider text-brand-200 uppercase">{{ __('Certifikáty') }}</span>
                                    <span class="block font-semibold group-hover:underline">{{ __('Overenie certifikátu') }}</span>
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="rounded-3xl bg-white p-6 text-slate-900 shadow-2xl ring-1 ring-black/5 sm:p-10 lg:col-span-3">
                    @if (session('contact_sent'))
                        <div class="flex flex-col items-center py-10 text-center" role="status">
                            <span class="rounded-full bg-accent/15 p-3 text-accent"><x-icon name="check" class="size-8" /></span>
                            <p class="mt-4 text-xl font-bold">{{ __('Ďakujeme, správa bola odoslaná.') }}</p>
                            <p class="mt-1 text-slate-600">{{ __('Ozveme sa vám čo najskôr.') }}</p>
                        </div>
                    @else
                        <h3 class="text-xl font-extrabold text-brand-700">{{ __('Napíšte nám') }}</h3>
                        <p class="mt-1 mb-6 text-sm text-slate-500">{{ __('Polia označené ako nepovinné nemusíte vypĺňať.') }}</p>
                        @if (session('error'))
                            <p class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">{{ session('error') }}</p>
                        @endif
                        <form method="POST" action="{{ route('contact.store') }}" class="grid gap-4 sm:grid-cols-2">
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
                                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 sm:w-auto">
                                    <x-icon name="mail" class="size-5" />{{ __('Odoslať správu') }}
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <footer class="relative overflow-hidden border-t-4 border-brand-600 bg-brand-50 text-sm text-slate-700">
        {{-- Decorative circles --}}
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="absolute -top-24 -right-24 size-80 rounded-full bg-brand-100"></div>
            <div class="absolute -bottom-32 -left-20 size-72 rounded-full border-[2.5rem] border-white/70"></div>
        </div>

        <div class="relative mx-auto max-w-6xl px-4 pt-16 pb-8 sm:px-6">
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-brand-600">
                        <x-logo class="h-7" />
                    </a>
                    <p class="mt-4 max-w-xs leading-6 text-slate-600">
                        {{ __('Online vzdelávacia platforma kybernetickej bezpečnosti pre firmy a organizácie. Kurzy, testy a certifikáty pre zamestnancov na jednom mieste.') }}
                    </p>
                    <a href="#kontakt" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-brand-600 px-5 py-2.5 font-semibold text-white shadow-sm transition hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                        {{ __('Chcem ukážku') }}<x-icon name="chevron-right" class="size-4" />
                    </a>
                </div>

                <nav class="lg:col-span-2" aria-labelledby="footer-platforma">
                    <h2 id="footer-platforma" class="text-xs font-bold tracking-wider text-brand-600 uppercase">{{ __('Platforma') }}</h2>
                    <ul class="mt-4 flex flex-col gap-3">
                        @foreach (['o-nas' => 'O nás', 'sluzby' => 'Služby', 'ako-to-funguje' => 'Ako to funguje', 'kontakt' => 'Kontakt'] as $anchor => $label)
                            <li><a href="#{{ $anchor }}" class="hover:text-brand-600 hover:underline">{{ __($label) }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <nav class="lg:col-span-3" aria-labelledby="footer-kurzy">
                    <h2 id="footer-kurzy" class="text-xs font-bold tracking-wider text-brand-600 uppercase">{{ __('Témy kurzov') }}</h2>
                    <ul class="mt-4 flex flex-col gap-3">
                        @foreach (array_slice($topics, 0, 5) as [$icon, $title])
                            <li><a href="#kurzy" class="hover:text-brand-600 hover:underline">{{ __($title) }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="lg:col-span-3">
                    <h2 class="text-xs font-bold tracking-wider text-brand-600 uppercase">{{ __('Kontakt a prístup') }}</h2>
                    <ul class="mt-4 flex flex-col gap-3">
                        @if (config('cysa.contact_email'))
                            <li>
                                <a href="mailto:{{ config('cysa.contact_email') }}" class="inline-flex items-center gap-2 hover:text-brand-600 hover:underline">
                                    <x-icon name="mail" class="size-5 text-brand-500" />{{ config('cysa.contact_email') }}
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('certificates.verify') }}" class="inline-flex items-center gap-2 hover:text-brand-600 hover:underline">
                                <x-icon name="badge" class="size-5 text-brand-500" />{{ __('Overiť certifikát') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 hover:text-brand-600 hover:underline">
                                <x-icon name="lock" class="size-5 text-brand-500" />{{ __('Prihlásenie') }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-brand-200 pt-6 text-slate-600 sm:flex-row">
                <p>© {{ now()->year }} {{ config('app.name') }} · {{ __('Kybernetická bezpečnosť pre firmy a organizácie') }}</p>
                <a href="#obsah" class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 font-semibold text-brand-600 shadow-xs ring-1 ring-brand-200 hover:bg-brand-100">
                    <x-icon name="arrow-up" class="size-4" />{{ __('Späť hore') }}
                </a>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

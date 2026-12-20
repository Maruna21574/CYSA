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
    <meta name="theme-color" content="#dce4f0">
    <title>{{ config('app.name') }} · {{ __('Kybernetická bezpečnosť pre firmy a organizácie') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/hero.js'])
    @livewireStyles
</head>
<body class="bg-white font-sans text-slate-900 antialiased">
    <a href="#obsah" class="sr-only z-50 bg-white px-4 py-2 focus:not-sr-only focus:fixed focus:top-2 focus:left-2">{{ __('Preskočiť na obsah') }}</a>

    <header class="fixed inset-x-0 top-3 z-40 px-4" x-data="{ open: false }" @keydown.escape.window="open = false">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white/95 px-4 py-3 shadow-lg shadow-brand-900/5 backdrop-blur sm:px-6" aria-label="{{ __('Hlavná navigácia') }}">
            <a href="{{ route('home') }}" class="text-brand-600"><x-logo class="h-6" /></a>

            <ul class="hidden items-center gap-6 text-sm font-semibold text-slate-700 lg:flex">
                @foreach ($nav as $anchor => $label)
                    <li><a href="#{{ $anchor }}" class="transition hover:text-rose-600">{{ __($label) }}</a></li>
                @endforeach
                <li><a href="{{ route('certificates.verify') }}" class="transition hover:text-rose-600">{{ __('Overiť certifikát') }}</a></li>
            </ul>

            <div class="flex items-center gap-2">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
                    <x-icon :name="auth()->check() ? 'home' : 'lock'" class="size-4" />{{ auth()->check() ? __('Do aplikácie') : __('Prihlásenie') }}
                </a>
                <button type="button" class="rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:hidden" @click="open = ! open" :aria-expanded="open" aria-controls="mobile-menu">
                    <span class="sr-only">{{ __('Menu') }}</span>
                    <x-icon name="menu" class="size-6" />
                </button>
            </div>
        </nav>

        <div id="mobile-menu" x-show="open" x-cloak x-transition class="mx-auto mt-2 max-w-6xl rounded-2xl border border-slate-200 bg-white p-4 shadow-lg lg:hidden" @click="open = false">
            <ul class="flex flex-col gap-1 font-semibold text-slate-700">
                @foreach ($nav as $anchor => $label)
                    <li><a href="#{{ $anchor }}" class="block rounded-lg px-3 py-2 hover:bg-slate-50">{{ __($label) }}</a></li>
                @endforeach
                <li><a href="{{ route('certificates.verify') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-50">{{ __('Overiť certifikát') }}</a></li>
            </ul>
        </div>
    </header>

    <main id="obsah">
        {{-- Hero --}}
        <section class="relative isolate flex min-h-[min(100svh,58rem)] items-center overflow-hidden bg-linear-to-b from-brand-100 via-brand-50 to-white pt-28 pb-20 text-brand-900">
            <canvas data-hero-canvas class="absolute inset-0 -z-10 size-full [mask-image:linear-gradient(to_bottom,black_65%,transparent)]" aria-hidden="true"></canvas>

            <div class="mx-auto grid w-full max-w-7xl items-center gap-16 px-5 sm:px-8 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-6">
                    <h1 class="font-display text-5xl leading-[1.05] font-bold tracking-tight sm:text-6xl xl:text-7xl">
                        <span class="rise block [--delay:.1s]">{{ __('Kybernetická') }}</span>
                        <span class="rise block [--delay:.22s]"><span class="underline decoration-accent decoration-4 underline-offset-8">{{ __('bezpečnosť') }}</span> {{ __('pre') }}</span>
                        <span class="rise block [--delay:.34s]"><span class="underline decoration-accent decoration-4 underline-offset-8">{{ __('firmy') }}</span></span>
                    </h1>
                    <p class="rise mt-8 max-w-lg text-lg leading-8 text-slate-700 [--delay:.55s]">
                        <strong class="font-semibold text-brand-900">{{ __('Pre zamestnancov firiem a organizácií.') }}</strong>
                        {{ __('Online kurzy kybernetickej bezpečnosti, testy s okamžitým vyhodnotením a certifikáty o absolvovaní.') }}
                    </p>
                    <div class="rise mt-10 flex flex-col gap-3 sm:flex-row sm:items-center [--delay:.7s]">
                        <a href="#kontakt" class="group inline-flex items-center justify-between gap-5 rounded-full bg-brand-600 py-2 pr-2 pl-7 font-semibold text-white shadow-xl shadow-brand-900/25 transition hover:bg-brand-800 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                            {{ __('Chcem ukážku') }}
                            <span class="flex size-11 items-center justify-center rounded-full bg-rose-600 text-white transition group-hover:translate-x-0.5"><x-icon name="chevron-right" class="size-5" /></span>
                        </a>
                        <a href="#kurzy" class="inline-flex min-h-15 items-center justify-center rounded-full bg-white px-7 font-semibold text-brand-900 ring-1 ring-brand-200 transition ring-inset hover:ring-2 hover:ring-brand-600 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                            {{ __('Pozrieť témy kurzov') }}
                        </a>
                    </div>
                </div>

                {{-- Animated example: the pointer heads for the button, the warning signs surface, the message is judged --}}
                <div class="rise relative mx-auto w-full max-w-lg lg:col-span-6 [--delay:.4s]" role="img" aria-label="{{ __('Ukážka phishingového e-mailu s vyznačenými varovnými znakmi: podozrivý odosielateľ, nátlak a falošný odkaz.') }}">
                    <div aria-hidden="true">
                        <div class="absolute inset-x-8 -top-4 h-24 rounded-3xl bg-white/70"></div>
                        <div class="absolute -inset-6 rounded-full bg-accent/20 blur-3xl"></div>

                        <div class="relative overflow-hidden rounded-3xl bg-white text-slate-800 shadow-[0_40px_90px_-30px_rgb(13_27_50/0.45)] ring-1 ring-brand-100">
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

        {{-- Services: an asymmetric grid; the whole card is clickable through the button's stretched hit area --}}
        <section id="sluzby" class="mx-auto max-w-7xl scroll-mt-20 px-5 py-24 sm:px-8 lg:py-32" aria-labelledby="sluzby-nadpis">
            <div class="reveal flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-rose-600 uppercase"><span class="h-0.5 w-10 bg-rose-600"></span>{{ __('Služby') }}</p>
                    <h2 id="sluzby-nadpis" class="font-display mt-4 text-4xl font-bold tracking-tight text-brand-900 sm:text-5xl lg:text-6xl">{{ __('Pre koho je CYSA') }}</h2>
                </div>
                <p class="max-w-sm text-lg leading-8 text-slate-600">{{ __('Jedna platforma pre vedenie, školiteľov aj zamestnancov.') }}</p>
            </div>

            <div class="mt-14 grid gap-5 lg:grid-cols-12">
                @foreach ($services as [$icon, $audience, $title, $items])
                    @php
                        $wide = $loop->first || $loop->last;
                        $filled = $loop->first;
                    @endphp
                    <article @class([
                        'reveal group relative flex cursor-pointer flex-col gap-8 overflow-hidden rounded-[2rem] border-2 p-8 transition duration-300 sm:p-10',
                        'lg:col-span-7 sm:flex-row sm:items-stretch' => $wide,
                        'lg:col-span-5' => ! $wide,
                        'border-brand-600 bg-brand-600 text-white shadow-2xl shadow-brand-900/25 hover:border-rose-600' => $filled,
                        'border-brand-50 bg-brand-50 hover:border-brand-600 hover:shadow-2xl hover:shadow-brand-900/15' => ! $filled,
                    ])>
                        <div class="flex flex-1 flex-col items-start">
                            <p @class(['text-xs font-bold tracking-widest uppercase', 'text-rose-300' => $filled, 'text-rose-600' => ! $filled])>{{ __($audience) }}</p>
                            <h3 @class(['font-display mt-2 text-3xl font-bold tracking-tight', 'text-brand-900' => ! $filled])>{{ __($title) }}</h3>
                            <ul @class(['mt-6 mb-8 flex flex-col gap-3', 'text-brand-100' => $filled, 'text-slate-700' => ! $filled])>
                                @foreach ($items as $item)
                                    <li class="flex items-start gap-3"><x-icon name="check" @class(['mt-1 size-4', 'text-rose-400' => $filled, 'text-rose-600' => ! $filled]) />{{ __($item) }}</li>
                                @endforeach
                            </ul>
                            <a href="#kontakt" aria-label="{{ __('Mám záujem') }}: {{ __($title) }}" class="mt-auto inline-flex items-center gap-3 rounded-full bg-rose-600 py-2 pr-2 pl-6 font-semibold text-white shadow-lg shadow-rose-600/30 transition group-hover:bg-rose-700 after:absolute after:inset-0 after:z-10 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                                {{ __('Mám záujem') }}
                                <span class="flex size-9 items-center justify-center rounded-full bg-white text-rose-600"><x-icon name="chevron-right" class="size-5 transition group-hover:translate-x-0.5" /></span>
                            </a>
                        </div>

                        @if ($loop->first)
                            <div class="flex w-full shrink-0 flex-col justify-end gap-4 self-end rounded-2xl bg-white p-6 sm:w-56" aria-hidden="true">
                                @foreach (['w-[92%] bg-brand-600', 'w-[78%] bg-accent', 'w-[64%] bg-brand-400', 'w-[38%] bg-rose-500'] as $bar)
                                    <div class="h-3 rounded-full bg-brand-50"><div class="h-3 rounded-full {{ $bar }}"></div></div>
                                @endforeach
                            </div>
                        @elseif ($loop->last)
                            <div class="flex w-full shrink-0 rotate-3 flex-col items-center justify-center gap-3 self-center rounded-2xl border-4 border-double border-brand-200 bg-white p-6 text-center shadow-lg transition duration-300 group-hover:rotate-0 sm:w-52" aria-hidden="true">
                                <span class="flex size-14 items-center justify-center rounded-full bg-rose-600 text-white"><x-icon name="badge" class="size-8" /></span>
                                <p class="font-display font-bold text-brand-900">{{ __('Certifikát') }}</p>
                                <span class="h-2 w-28 rounded-full bg-brand-100"></span>
                                <span class="h-2 w-20 rounded-full bg-brand-100"></span>
                            </div>
                        @else
                            <span class="absolute -top-6 -right-6 text-brand-100" aria-hidden="true"><x-icon :name="$icon" class="size-40" /></span>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>

        {{-- About: the lead as a large statement, the rest as two cards next to the numbers --}}
        <section id="o-nas" class="scroll-mt-20 bg-[linear-gradient(to_bottom,white,var(--color-brand-50)_14rem,var(--color-brand-50)_calc(100%-14rem),white)] py-24 lg:py-32" aria-labelledby="o-nas-nadpis">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="reveal mx-auto max-w-4xl text-center">
                    <h2 id="o-nas-nadpis" class="inline-block rounded-full bg-rose-600 px-5 py-1.5 text-sm font-bold tracking-widest text-white uppercase">{{ __('O nás') }}</h2>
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

        {{-- Course topics: light background, large dark text --}}
        <section id="kurzy" class="mx-auto max-w-7xl scroll-mt-20 px-5 py-24 sm:px-8 lg:py-32" aria-labelledby="kurzy-nadpis">
            <div class="reveal mx-auto max-w-3xl text-center">
                <h2 id="kurzy-nadpis" class="font-display text-4xl font-bold tracking-tight text-brand-900 sm:text-5xl lg:text-6xl">{{ __('Aké kurzy u nás nájdete') }}</h2>
                <p class="mt-6 text-lg leading-8 text-slate-700">{{ __('Každá téma obsahuje výklad, študijné materiály a krátke testy s vysvetlením správnych odpovedí. Firemní školitelia si môžu vytvárať vlastné kurzy.') }}</p>
            </div>

            <ul class="mt-14 grid gap-5 md:grid-cols-2">
                @foreach ($topics as [$icon, $title, $text])
                    <li class="reveal group flex gap-5 rounded-3xl border-2 border-brand-100 bg-white p-6 transition duration-300 hover:border-brand-600 hover:shadow-xl hover:shadow-brand-900/10 sm:gap-6 sm:p-8">
                        <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-brand-600 text-white transition group-hover:bg-rose-600 sm:size-16"><x-icon :name="$icon" class="size-7 sm:size-8" /></span>
                        <div>
                            <h3 class="font-display text-xl font-bold tracking-tight text-brand-900 sm:text-2xl">{{ __($title) }}</h3>
                            <p class="mt-2 text-base leading-7 text-slate-700">{{ __($text) }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Try it: three messages to judge, answered entirely in the browser --}}
        <section class="bg-[linear-gradient(to_bottom,white,var(--color-brand-50)_14rem,var(--color-brand-50)_calc(100%-14rem),white)] py-24 lg:py-32" aria-labelledby="test-nadpis">
            <div class="mx-auto max-w-7xl px-5 sm:px-8" x-data="{ done: 0, right: 0 }">
                <div class="reveal mx-auto max-w-3xl text-center">
                    <p class="inline-block rounded-full bg-rose-600 px-5 py-1.5 text-sm font-bold tracking-widest text-white uppercase">{{ __('Vyskúšajte si to') }}</p>
                    <h2 id="test-nadpis" class="font-display mt-6 text-4xl font-bold tracking-tight text-brand-900 sm:text-5xl lg:text-6xl">{{ __('Spoznáte podvod?') }}</h2>
                    <p class="mt-6 text-lg leading-8 text-slate-700">{{ __('Tri správy, aké môžu prísť do práce. Pri každej sa rozhodnite, či je to podvod.') }}</p>
                </div>

                <div class="mt-14 grid gap-5 lg:grid-cols-3">
                    @foreach ([
                        ['SMS', 'Kuriér', 'Vašu zásielku sa nepodarilo doručiť. Doplaťte 1,20 € na adrese http://kurier-doplatok.example, inak ju vrátime odosielateľovi.', true, 'Malý poplatok, časový nátlak a neznáma adresa. Cieľom sú údaje z vašej platobnej karty.'],
                        ['E-mail', 'IT oddelenie', 'V piatok od 18:00 bude systém pre údržbu nedostupný. Nemusíte nič robiť.', false, 'Správa od vás nič nežiada: žiadny odkaz, heslo ani platbu. Ak máte pochybnosti, overte si ju u IT.'],
                        ['Chat', 'Riaditeľ', 'Som na porade, nemôžem volať. Kúp hneď darčekové karty za 300 € a pošli mi kódy.', true, 'Nezvyčajná žiadosť, ponáhľanie a zákaz overenia. Zavolajte dotyčnému na známe číslo.'],
                    ] as [$channel, $sender, $message, $scam, $why])
                        <article class="reveal flex flex-col rounded-[2rem] bg-white p-7 shadow-xl shadow-brand-900/5 sm:p-8" x-data="{ picked: null }">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-display text-lg font-bold text-brand-900">{{ __($sender) }}</p>
                                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-600">{{ __($channel) }}</span>
                            </div>
                            <p class="mt-5 mb-6 rounded-2xl rounded-tl-sm bg-brand-50 p-5 leading-7 break-words text-slate-800">{{ __($message) }}</p>

                            <div class="mt-auto grid grid-cols-2 gap-3" x-show="picked === null">
                                <button type="button" class="rounded-full bg-rose-600 px-3 py-3 text-sm font-semibold text-white transition hover:bg-rose-700" @click="picked = true; done += 1; right += {{ $scam ? 1 : 0 }}">{{ __('Je to podvod') }}</button>
                                <button type="button" class="rounded-full bg-brand-600 px-3 py-3 text-sm font-semibold text-white transition hover:bg-brand-800" @click="picked = false; done += 1; right += {{ $scam ? 0 : 1 }}">{{ __('Je v poriadku') }}</button>
                            </div>

                            <div class="mt-auto" role="status">
                                <div x-show="picked !== null" x-cloak x-transition.duration.400ms
                                     class="rounded-2xl border-2 p-5" :class="picked === {{ $scam ? 'true' : 'false' }} ? 'border-brand-600' : 'border-rose-600'">
                                    <p class="font-bold text-brand-900" x-show="picked === {{ $scam ? 'true' : 'false' }}">{{ __('Správne!') }}</p>
                                    <p class="font-bold text-rose-600" x-show="picked !== {{ $scam ? 'true' : 'false' }}">{{ $scam ? __('Pozor, toto bol podvod.') : __('Táto správa bola v poriadku.') }}</p>
                                    <p class="mt-1 text-sm leading-6 text-slate-700">{{ __($why) }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div role="status">
                    <div x-show="done === 3" x-cloak x-transition.duration.500ms class="mt-10 flex flex-col items-center gap-5 rounded-[2rem] bg-brand-600 p-8 text-center text-white sm:flex-row sm:justify-between sm:text-left">
                        <p class="font-display text-2xl font-bold">{{ __('Váš výsledok:') }} <span x-text="right"></span> / 3</p>
                        <a href="#kontakt" class="inline-flex items-center gap-3 rounded-full bg-rose-600 py-2 pr-2 pl-6 font-semibold transition hover:bg-rose-700">
                            {{ __('Chcem školenie pre tím') }}
                            <span class="flex size-9 items-center justify-center rounded-full bg-white text-rose-600"><x-icon name="chevron-right" class="size-5" /></span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- How it works + features --}}
        <section id="ako-to-funguje" class="mx-auto max-w-7xl scroll-mt-20 px-5 py-24 sm:px-8 lg:py-32" aria-labelledby="postup-nadpis">
            <h2 id="postup-nadpis" class="reveal font-display text-center text-4xl font-bold tracking-tight text-brand-900 sm:text-5xl lg:text-6xl">{{ __('Ako to funguje') }}</h2>

            <ol class="relative mt-16 grid gap-10 lg:grid-cols-4 lg:gap-6">
                <li class="absolute top-8 right-[12.5%] left-[12.5%] hidden h-0.5 bg-gradient-to-r from-brand-600 via-accent to-rose-600 lg:block" aria-hidden="true"></li>
                @foreach ($steps as [$title, $text])
                    <li class="reveal relative flex gap-5 lg:flex-col lg:items-center lg:gap-0 lg:text-center">
                        <span @class(['font-display flex size-16 shrink-0 items-center justify-center rounded-full text-2xl font-bold text-white ring-8 ring-white', 'bg-rose-600' => $loop->last, 'bg-brand-600' => ! $loop->last])>{{ $loop->iteration }}</span>
                        <div class="lg:mt-6 lg:px-3">
                            <h3 class="text-lg font-bold text-brand-900">{{ __($title) }}</h3>
                            <p class="mt-2 leading-7 text-slate-600">{{ __($text) }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="reveal mt-24 rounded-[2rem] border border-brand-100 p-8 shadow-xl shadow-brand-900/5 sm:p-12">
                <h3 class="font-display text-2xl font-bold tracking-tight text-brand-900 sm:text-3xl">{{ __('Všetko, čo vaša firma potrebuje, na jednom mieste') }}</h3>
                <ul class="mt-8 grid gap-x-8 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($features as $feature)
                        <li class="flex items-center gap-4 text-slate-700">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600"><x-icon name="check" class="size-4" /></span>{{ __($feature) }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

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

        {{-- Contact --}}
        <section id="kontakt" class="scroll-mt-20 px-3 pb-3 sm:px-5 sm:pb-5" aria-labelledby="kontakt-nadpis">
            <div class="relative isolate overflow-hidden rounded-[2.5rem] bg-brand-600 py-20 text-white lg:py-28">
                <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                    <div class="absolute -top-40 -left-40 size-[32rem] rounded-full border-[5rem] border-white/5"></div>
                    <div class="absolute -right-32 -bottom-52 size-[34rem] rounded-full bg-rose-600/40 blur-3xl"></div>
                </div>

                <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-5">
                    <div class="reveal lg:col-span-2">
                        <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-rose-300 uppercase"><span class="h-0.5 w-10 bg-rose-400"></span>{{ __('Kontakt') }}</p>
                        <h2 id="kontakt-nadpis" class="font-display mt-4 text-4xl font-bold tracking-tight text-balance sm:text-5xl">{{ __('Máte záujem alebo otázku?') }}</h2>
                        <p class="mt-6 text-lg leading-8 text-brand-100">{{ __('Chcete platformu vyskúšať vo vašej firme alebo máte otázku ku kurzom? Napíšte nám – ozveme sa čo najskôr.') }}</p>

                        <ul class="mt-10 flex flex-col gap-4">
                            @if (config('cysa.contact_email'))
                                <li>
                                    <a href="mailto:{{ config('cysa.contact_email') }}" class="group flex items-center gap-4 rounded-full bg-white/10 p-2 pr-6 transition hover:bg-white hover:text-brand-900">
                                        <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white"><x-icon name="mail" class="size-5" /></span>
                                        <span class="min-w-0 font-semibold break-all">{{ config('cysa.contact_email') }}</span>
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('certificates.verify') }}" class="group flex items-center gap-4 rounded-full bg-white/10 p-2 pr-6 transition hover:bg-white hover:text-brand-900">
                                    <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-accent text-white"><x-icon name="badge" class="size-5" /></span>
                                    <span class="font-semibold">{{ __('Overenie certifikátu') }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="reveal rounded-[2rem] bg-white p-6 text-slate-900 shadow-2xl sm:p-10 lg:col-span-3">
                        @if (session('contact_sent'))
                            <div class="flex flex-col items-center py-10 text-center" role="status">
                                <span class="rounded-full bg-brand-50 p-3 text-brand-600"><x-icon name="check" class="size-8" /></span>
                                <p class="mt-4 text-xl font-bold">{{ __('Ďakujeme, správa bola odoslaná.') }}</p>
                                <p class="mt-1 text-slate-600">{{ __('Ozveme sa vám čo najskôr.') }}</p>
                            </div>
                        @else
                            <h3 class="font-display text-2xl font-bold text-brand-900">{{ __('Napíšte nám') }}</h3>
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
                                    <button type="submit" class="group flex w-full items-center justify-between gap-4 rounded-full bg-brand-600 py-2 pr-2 pl-7 font-semibold text-white transition hover:bg-brand-800 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                                        {{ __('Odoslať správu') }}
                                        <span class="flex size-11 items-center justify-center rounded-full bg-rose-600 transition group-hover:translate-x-0.5"><x-icon name="chevron-right" class="size-5" /></span>
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-white pt-16 pb-8 text-sm text-slate-600">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <a href="{{ route('home') }}" class="inline-block text-brand-600"><x-logo class="h-8" /></a>
                    <p class="mt-5 max-w-xs leading-6">{{ __('Online vzdelávacia platforma kybernetickej bezpečnosti pre firmy a organizácie. Kurzy, testy a certifikáty pre zamestnancov na jednom mieste.') }}</p>
                </div>

                <nav class="lg:col-span-2" aria-labelledby="footer-platforma">
                    <h2 id="footer-platforma" class="text-xs font-bold tracking-widest text-rose-600 uppercase">{{ __('Platforma') }}</h2>
                    <ul class="mt-4 flex flex-col gap-3">
                        @foreach (['o-nas' => 'O nás', 'sluzby' => 'Služby', 'ako-to-funguje' => 'Ako to funguje', 'kontakt' => 'Kontakt'] as $anchor => $label)
                            <li><a href="#{{ $anchor }}" class="hover:text-brand-600 hover:underline">{{ __($label) }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <nav class="lg:col-span-3" aria-labelledby="footer-kurzy">
                    <h2 id="footer-kurzy" class="text-xs font-bold tracking-widest text-rose-600 uppercase">{{ __('Témy kurzov') }}</h2>
                    <ul class="mt-4 flex flex-col gap-3">
                        @foreach (array_slice($topics, 0, 5) as [$icon, $title])
                            <li><a href="#kurzy" class="hover:text-brand-600 hover:underline">{{ __($title) }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="lg:col-span-2">
                    <h2 class="text-xs font-bold tracking-widest text-rose-600 uppercase">{{ __('Kontakt a prístup') }}</h2>
                    <ul class="mt-4 flex flex-col gap-3">
                        @if (config('cysa.contact_email'))
                            <li><a href="mailto:{{ config('cysa.contact_email') }}" class="break-all hover:text-brand-600 hover:underline">{{ config('cysa.contact_email') }}</a></li>
                        @endif
                        <li><a href="{{ route('certificates.verify') }}" class="hover:text-brand-600 hover:underline">{{ __('Overiť certifikát') }}</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-brand-600 hover:underline">{{ __('Prihlásenie') }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-brand-100 pt-6 sm:flex-row">
                <p>© {{ now()->year }} {{ config('app.name') }} · {{ __('Kybernetická bezpečnosť pre firmy a organizácie') }}</p>
                <a href="#obsah" class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-4 py-2 font-semibold text-brand-600 hover:bg-brand-100">
                    <x-icon name="arrow-up" class="size-4" />{{ __('Späť hore') }}
                </a>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

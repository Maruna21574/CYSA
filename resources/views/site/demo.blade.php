@php
    $views = [
        'zamestnanec' => [
            'number' => '01',
            'kicker' => __('Pohľad zamestnanca'),
            'title' => __('Učí sa, skúša sa a vidí svoj pokrok'),
            'lead' => __('Dostanete vlastný skúšobný účet. Prejdite lekciu, odomknite test a pozrite si, čo ste vedeli a čo nie.'),
            'button' => __('Vstúpiť ako zamestnanec'),
            'image' => 'demo/lekcia.jpg',
            'address' => __('Lekcia v kurze'),
            'features' => [
                ['book', __('Lekcie krok za krokom'), __('Zrozumiteľné texty s príkladmi a zdrojmi. Ďalšia lekcia sa otvorí po dokončení predošlej.')],
                ['shield', __('Testy s vysvetlením'), __('Vstupný test ukáže, kde začínate. Po záverečnom teste vidíte správne odpovede a prečo.')],
                ['badge', __('Certifikáty a úspechy'), __('Za zvládnutý kurz je certifikát na stiahnutie, overiteľný cez kód.')],
            ],
        ],
        'admin' => [
            'number' => '02',
            'kicker' => __('Pohľad administrátora'),
            'title' => __('Máte prehľad, ako je na tom celá firma'),
            'lead' => __('Vstúpite do vzorovej firmy s oddeleniami a zamestnancami, ktorí už majú za sebou školenia a testy.'),
            'button' => __('Vstúpiť ako administrátor'),
            'image' => 'demo/analytika.jpg',
            'address' => __('Analytika firmy'),
            'features' => [
                ['users', __('Ľudia a oddelenia'), __('Kto už školenie dokončil, kto ešte nezačal a ako si vedú jednotlivé oddelenia.')],
                ['chart', __('Slabé miesta na prvý pohľad'), __('Úspešnosť podľa tém ukáže, čo treba zopakovať.')],
                ['check', __('Pred a po školení'), __('Porovnanie vstupného a výstupného testu ukazuje, čo školenie prinieslo.')],
            ],
        ],
    ];
@endphp

<x-site.layout
    :title="__('Vyskúšajte si ukážku').' · '.config('app.name')"
    :description="__('Vstúpte jedným klikom do skutočnej aplikácie so vzorovou firmou: kurzy, testy a prehľady pre zamestnanca aj administrátora.')"
    class="pt-20"
>
    <section class="relative isolate overflow-hidden bg-linear-to-b from-brand-100 via-brand-50 to-white px-5 pt-14 pb-20 sm:px-8 lg:pt-20 lg:pb-28">
        <div class="pointer-events-none absolute -top-40 -right-24 -z-10 size-[34rem] rounded-full bg-accent/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute bottom-0 -left-40 -z-10 size-[28rem] rounded-full bg-rose-200/40 blur-3xl" aria-hidden="true"></div>

        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-14 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
            <div class="min-w-0">
                <p class="rise inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white px-4 py-1.5 text-sm font-semibold text-brand-900 shadow-sm">
                    <span class="size-2 rounded-full bg-green-500" aria-hidden="true"></span>{{ __('Živá ukážka · bez registrácie') }}
                </p>
                <h1 class="rise font-display mt-6 text-4xl font-bold tracking-tight text-balance text-brand-900 sm:text-5xl lg:text-6xl">{{ __('Vyskúšajte si celú aplikáciu') }}</h1>
                <p class="rise mt-6 max-w-xl text-lg leading-8 text-slate-700 [--delay:.15s]">{{ __('Jedným klikom vstúpite do skutočnej aplikácie so vzorovou firmou. Vyberte si, z ktorej strany sa na ňu chcete pozrieť.') }}</p>

                @if (session('error'))
                    <p role="alert" class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-semibold text-rose-800">{{ session('error') }}</p>
                @endif

                <div class="rise mt-9 flex flex-col gap-3 [--delay:.3s] sm:max-w-sm">
                    <x-site.demo-button role="zamestnanec">{{ __('Vstúpiť ako zamestnanec') }}</x-site.demo-button>
                    <x-site.demo-button role="admin" :primary="false">{{ __('Vstúpiť ako administrátor') }}</x-site.demo-button>
                </div>
                <p class="mt-4 text-sm text-slate-500">{{ __('Otvorí sa na novej karte. Mená a výsledky sú vymyslené.') }}</p>
            </div>

            <div class="rise relative min-w-0 pb-16 [--delay:.25s] sm:pb-24">
                <x-site.browser-frame src="demo/admin.jpg" :alt="__('Prehľad firmy v aplikácii')" :label="__('Administrátor · prehľad firmy')" :lazy="false" class="ml-auto w-[88%]" />
                <x-site.browser-frame src="demo/zamestnanec.jpg" :alt="__('Prehľad zamestnanca v aplikácii')" :label="__('Zamestnanec · môj prehľad')" :lazy="false" class="absolute bottom-0 left-0 w-[66%]" />
            </div>
        </div>
    </section>

    @foreach ($views as $role => $view)
        <section @class(['px-5 py-16 sm:px-8 lg:py-24', 'bg-brand-50' => $role === 'admin'])>
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 lg:grid-cols-2 lg:gap-16">
                <div @class(['min-w-0', 'lg:order-2' => $role === 'admin'])>
                    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-rose-600 uppercase">
                        <span class="font-display text-5xl tracking-tight text-brand-200" aria-hidden="true">{{ $view['number'] }}</span>{{ $view['kicker'] }}
                    </p>
                    <h2 class="font-display mt-4 text-3xl font-bold tracking-tight text-balance text-brand-900 sm:text-4xl">{{ $view['title'] }}</h2>
                    <p class="mt-4 text-lg leading-8 text-slate-700">{{ $view['lead'] }}</p>

                    <ul class="mt-8 flex flex-col gap-5">
                        @foreach ($view['features'] as [$icon, $title, $text])
                            <li class="reveal flex gap-4">
                                <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-brand-600 text-white"><x-icon :name="$icon" class="size-6" /></span>
                                <span class="min-w-0">
                                    <span class="block font-bold text-brand-900">{{ $title }}</span>
                                    <span class="mt-1 block text-sm leading-6 text-slate-600">{{ $text }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <x-site.demo-button :role="$role" class="mt-9 sm:max-w-sm">{{ $view['button'] }}</x-site.demo-button>
                </div>

                <x-site.browser-frame :src="$view['image']" :alt="$view['address']" :label="$view['address']" class="reveal min-w-0" />
            </div>
        </section>
    @endforeach

    <section class="px-5 py-16 sm:px-8 lg:py-24">
        <div class="mx-auto max-w-7xl">
            <h2 class="font-display max-w-2xl text-3xl font-bold tracking-tight text-balance text-brand-900 sm:text-4xl">{{ __('Kurzy, ktoré na vás v ukážke čakajú') }}</h2>
            <ul class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (app(\App\Services\Library\CourseLibrary::class)->catalogue() as $course)
                    <li class="reveal flex min-w-0 items-center gap-4 rounded-2xl border border-brand-100 bg-white p-3 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-900/10">
                        <img src="{{ asset('demo/kurzy/'.$course['slug'].'.jpg') }}" alt="" width="96" height="96" loading="lazy" class="size-24 shrink-0 rounded-xl object-cover">
                        <div class="min-w-0">
                            <h3 class="font-display leading-snug font-bold text-brand-900">{{ $course['title'] }}</h3>
                            <p class="mt-1.5 text-xs font-bold tracking-widest text-rose-600 uppercase">{{ trans_choice(':count lekcia|:count lekcie|:count lekcií', $course['lessons']) }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
            <p class="mt-8 max-w-3xl text-sm leading-6 text-slate-500">{{ __('V ukážke sú vypnuté zmeny účtov, mazanie, nahrávanie súborov, generovanie otázok cez AI a odosielanie e-mailov. Vo vlastnom účte firmy všetko funguje.') }}</p>
        </div>
    </section>

    <x-site.cta />
</x-site.layout>

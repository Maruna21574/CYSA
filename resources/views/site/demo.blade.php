@php
    $views = [
        'zamestnanec' => [
            'title' => __('Som zamestnanec'),
            'lead' => __('Študujte lekcie, robte testy a zbierajte certifikáty vo vlastnom skúšobnom účte.'),
            'button' => __('Vstúpiť ako zamestnanec'),
            'icon' => 'users',
            'points' => [
                __('Môj prehľad s rozpracovanými kurzmi a testami'),
                __('Celé lekcie so zdrojmi, odomykané jedna po druhej'),
                __('Vstupný a záverečné testy s vysvetlením odpovedí'),
                __('Výsledky, certifikáty na stiahnutie a úspechy'),
            ],
        ],
        'admin' => [
            'title' => __('Som administrátor firmy'),
            'lead' => __('Pozrite sa, ako vidíte svojich ľudí, ich pokrok a výsledky testov.'),
            'button' => __('Vstúpiť ako administrátor'),
            'icon' => 'building',
            'points' => [
                __('Prehľad firmy, oddelenia a zamestnanci'),
                __('Kurzy, lekcie a banka otázok'),
                __('Priraďovanie školení a výsledky testov'),
                __('Analytika a porovnanie pred a po školení'),
            ],
        ],
    ];
@endphp

<x-site.layout
    :title="__('Vyskúšajte si ukážku').' · '.config('app.name')"
    :description="__('Vstúpte jedným klikom do skutočnej aplikácie so vzorovou firmou: kurzy, testy a prehľady pre zamestnanca aj administrátora.')"
    class="pt-20"
>
    <section class="bg-linear-to-b from-brand-100 via-brand-50 to-white px-3 pt-12 pb-16 sm:px-5">
        <div class="mx-auto max-w-3xl text-center">
            <h1 class="font-display text-4xl font-bold tracking-tight text-balance text-brand-900 sm:text-5xl">{{ __('Vyskúšajte si celú aplikáciu') }}</h1>
            <p class="mt-4 text-lg leading-8 text-slate-700">{{ __('Nie je to video ani obrázky. Jedným klikom vstúpite do skutočnej aplikácie so vzorovou firmou a uvidíte presne to, čo po prihlásení.') }}</p>
            <p class="mt-3 text-sm font-semibold text-slate-500">{{ __('Bez registrácie · bez hesla · mená a výsledky sú vymyslené') }}</p>
        </div>

        @if (session('error'))
            <p role="alert" class="mx-auto mt-6 max-w-3xl rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3 text-center text-sm font-semibold text-rose-800">{{ session('error') }}</p>
        @endif

        <div class="mx-auto mt-10 grid max-w-6xl grid-cols-1 gap-6 lg:grid-cols-2">
            @foreach ($views as $role => $view)
                <article class="flex min-w-0 flex-col overflow-hidden rounded-3xl border border-brand-100 bg-white shadow-[0_30px_70px_-35px_rgb(13_27_50/0.45)]">
                    <div class="border-b border-brand-100 bg-brand-900 px-4 pt-4">
                        <img src="{{ asset('demo/'.$role.'.jpg') }}" alt="{{ __('Obrazovka aplikácie: :view', ['view' => $view['title']]) }}" width="1200" height="750" class="aspect-[16/10] w-full rounded-t-xl object-cover object-top">
                    </div>
                    <div class="flex flex-1 flex-col p-6 sm:p-8">
                        <h2 class="flex items-center gap-3 font-display text-2xl font-bold text-brand-900">
                            <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-brand-600 text-white"><x-icon :name="$view['icon']" class="size-5" /></span>{{ $view['title'] }}
                        </h2>
                        <p class="mt-3 leading-7 text-slate-700">{{ $view['lead'] }}</p>
                        <ul class="mt-4 flex flex-col gap-2 text-sm text-slate-700">
                            @foreach ($view['points'] as $point)
                                <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-rose-600" />{{ $point }}</li>
                            @endforeach
                        </ul>
                        <form method="POST" action="{{ route('demo.start', $role) }}" class="mt-auto pt-6">
                            @csrf
                            <button type="submit" class="group inline-flex w-full items-center justify-between gap-3 rounded-full bg-brand-600 py-2 pr-2 pl-6 font-semibold text-white shadow-xl shadow-brand-900/25 transition hover:bg-brand-800 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-600">
                                {{ $view['button'] }}
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-rose-600 transition group-hover:translate-x-0.5"><x-icon name="chevron-right" class="size-5" /></span>
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <p class="mx-auto mt-6 max-w-3xl text-center text-sm leading-6 text-slate-600">{{ __('V ukážke sú vypnuté zmeny účtov, mazanie, nahrávanie súborov, generovanie otázok cez AI a odosielanie e-mailov. Vo vlastnom účte firmy všetko funguje.') }}</p>
    </section>

    <section class="px-3 py-16 sm:px-5">
        <div class="mx-auto max-w-6xl">
            <h2 class="text-center font-display text-3xl font-bold tracking-tight text-balance text-brand-900 sm:text-4xl">{{ __('Kurzy, ktoré na vás v ukážke čakajú') }}</h2>
            <ul class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (app(\App\Services\Library\CourseLibrary::class)->catalogue() as $course)
                    <li class="reveal min-w-0 overflow-hidden rounded-3xl border border-brand-100 bg-white shadow-sm">
                        <img src="{{ asset('demo/kurzy/'.$course['slug'].'.jpg') }}" alt="" loading="lazy" class="aspect-[16/9] w-full object-cover">
                        <div class="p-5">
                            <p class="text-xs font-bold tracking-widest text-rose-600 uppercase">{{ trans_choice(':count lekcia|:count lekcie|:count lekcií', $course['lessons']) }}</p>
                            <h3 class="mt-2 font-display text-lg font-bold text-brand-900">{{ $course['title'] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">{{ $course['description'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-site.cta />
</x-site.layout>

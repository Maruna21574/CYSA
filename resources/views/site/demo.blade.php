@push('head')
    @vite('resources/js/demo.js')
@endpush

<x-site.layout
    :title="__('Vyskúšajte si ukážku').' · '.config('app.name')"
    :description="__('Interaktívna ukážka školenia kybernetickej bezpečnosti: pozrite sa, čo vidí zamestnanec a čo administrátor firmy.')"
    class="pt-20"
>
    <section class="bg-linear-to-b from-brand-100 via-brand-50 to-white px-3 pt-12 pb-16 sm:px-5">
        <div class="mx-auto max-w-3xl text-center">
            <h1 class="font-display text-4xl font-bold tracking-tight text-balance text-brand-900 sm:text-5xl">{{ __('Vyskúšajte si ukážku') }}</h1>
            <p class="mt-4 text-lg leading-8 text-slate-700">{{ __('Takto aplikácia funguje po prihlásení. Prejdite lekcie, urobte test a potom sa pozrite, ako váš výsledok vidí firma.') }}</p>
            <p class="mt-3 text-sm text-slate-500">{{ __('Mená a čísla sú vymyslené, nič sa neukladá a netreba sa prihlasovať.') }}</p>
        </div>

        <div x-data="demo(@js(\App\Support\DemoContent::all()))" class="mx-auto mt-10 max-w-6xl">
            {{-- Who is looking --}}
            <div class="mx-auto flex w-fit max-w-full flex-wrap justify-center gap-1 rounded-3xl border border-brand-100 bg-white p-1.5 shadow-lg shadow-brand-900/10" role="group" aria-label="{{ __('Pohľad') }}">
                @foreach (['employee' => ['users', 'Zamestnanec'], 'admin' => ['building', 'Administrátor firmy']] as $role => [$icon, $label])
                    <button type="button" class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold transition" @click="switchRole('{{ $role }}')" :aria-pressed="role === '{{ $role }}'"
                            :class="role === '{{ $role }}' ? 'bg-brand-600 text-white' : 'text-brand-900 hover:bg-brand-50'">
                        <x-icon :name="$icon" class="size-4" />{{ __($label) }}
                    </button>
                @endforeach
            </div>

            <ul class="mt-4 flex flex-wrap justify-center gap-x-6 gap-y-1 text-sm font-semibold">
                <li class="flex items-center gap-2" :class="tried.employee ? 'text-green-700' : 'text-slate-600'"><span x-text="tried.employee ? '✓' : '1.'"></span>{{ __('Urobte test ako zamestnanec') }}</li>
                <li class="flex items-center gap-2" :class="tried.admin ? 'text-green-700' : 'text-slate-600'"><span x-text="tried.admin ? '✓' : '2.'"></span>{{ __('Prepnite sa na administrátora') }}</li>
            </ul>

            {{-- The application window --}}
            <div class="relative mt-6 overflow-hidden rounded-3xl border border-brand-200 bg-brand-50 shadow-[0_40px_90px_-30px_rgb(13_27_50/0.45)] lg:grid lg:h-[46rem] lg:grid-cols-[15rem_minmax(0,1fr)]">
                <aside class="bg-linear-to-b from-brand-900 to-brand-600 p-3 text-white lg:flex lg:flex-col lg:p-4">
                    <div class="hidden px-2 py-2 lg:block"><x-logo class="h-6" /></div>

                    <nav class="flex flex-wrap gap-1 lg:mt-6 lg:flex-col" aria-label="{{ __('Menu ukážky') }}">
                        @foreach (['employee' => [['home', 'home', 'Môj prehľad'], ['badges', 'trophy', 'Úspechy'], ['certificates', 'badge', 'Certifikáty']], 'admin' => [['home', 'home', 'Prehľad firmy'], ['people', 'users', 'Zamestnanci'], ['courses', 'book', 'Kurzy'], ['analytics', 'chart', 'Analytika']]] as $role => $items)
                            @foreach ($items as [$screen, $icon, $label])
                                <button type="button" x-show="role === '{{ $role }}'" @if ($role === 'admin') x-cloak @endif @click="open('{{ $screen }}')"
                                        class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm font-semibold transition lg:py-2.5"
                                        :class="screen === '{{ $screen }}' @if ($screen === 'home' && $role === 'employee') || ['course', 'lesson', 'quiz', 'result'].includes(screen) @endif ? 'bg-white text-brand-900' : 'text-brand-100 hover:bg-white/10'">
                                    <x-icon :name="$icon" class="size-4" />{{ __($label) }}
                                </button>
                            @endforeach
                        @endforeach
                    </nav>

                    <button type="button" class="mt-auto hidden rounded-xl border border-white/20 px-3 py-2 text-sm font-semibold text-brand-100 hover:bg-white/10 lg:block" @click="window.location.reload()">{{ __('Začať odznova') }}</button>
                </aside>

                <div class="flex min-h-0 min-w-0 flex-col">
                    <header class="flex items-center justify-between gap-3 border-b border-brand-100 bg-white px-4 py-3 sm:px-6">
                        <p class="min-w-0 text-sm font-bold text-brand-900">{{ __('Vzorová firma s.r.o.') }}</p>
                        <p class="flex items-center gap-2 text-right text-sm">
                            <span class="hidden sm:block" x-text="role === 'admin' ? 'Eva Administrátorka' : 'Vy (ukážkový zamestnanec)'"></span>
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs font-bold text-white" x-text="role === 'admin' ? 'EA' : 'VY'"></span>
                        </p>
                    </header>

                    <div id="demo-content" class="scroll-mt-28 min-h-[32rem] min-w-0 flex-1 p-4 sm:p-6 lg:overflow-y-auto">
                        @include('site.demo.employee')
                        @include('site.demo.admin')
                    </div>
                </div>

                <p x-show="toast" x-cloak x-transition x-text="toast" role="status" class="absolute right-3 bottom-3 left-3 z-10 rounded-xl bg-brand-900 px-4 py-3 text-sm font-semibold text-white shadow-xl sm:left-auto sm:max-w-sm"></p>
            </div>

            <div class="mt-4 text-center lg:hidden">
                <button type="button" class="rounded-full border border-brand-200 bg-white px-5 py-2.5 text-sm font-semibold text-brand-900" @click="window.location.reload()">{{ __('Začať odznova') }}</button>
            </div>
        </div>
    </section>

    <x-site.cta />
</x-site.layout>

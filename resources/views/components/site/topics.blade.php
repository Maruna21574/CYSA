@props(['heading' => 'h2'])

@php
    $topics = \App\Support\SiteContent::topics();
    $details = \App\Support\SiteContent::details();
@endphp

{{-- Course topics: light background, large dark text --}}
<section id="kurzy" class="mx-auto max-w-7xl scroll-mt-20 px-5 py-24 sm:px-8 lg:py-32" aria-labelledby="kurzy-nadpis">
    <div class="reveal mx-auto max-w-3xl text-center">
        <{{ $heading }} id="kurzy-nadpis" class="font-display text-4xl font-bold tracking-tight text-brand-900 sm:text-5xl lg:text-6xl">{{ __('Aké kurzy u nás nájdete') }}</{{ $heading }}>
        <p class="mt-6 text-lg leading-8 text-slate-700">{{ __('Každá téma obsahuje výklad, študijné materiály a krátke testy s vysvetlením správnych odpovedí. Firemní školitelia si môžu vytvárať vlastné kurzy.') }}</p>
    </div>

    <ul class="mt-14 grid gap-5 md:grid-cols-2">
        @foreach ($topics as [$icon, $title, $text])
            @php
                [$about, $situations, $skills] = $details[$loop->index];
            @endphp
            <li class="reveal group relative flex cursor-pointer gap-5 rounded-3xl border-2 border-brand-100 bg-white p-6 transition duration-300 hover:border-brand-600 hover:shadow-xl hover:shadow-brand-900/10 sm:gap-6 sm:p-8" x-data>
                <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-brand-600 text-white transition group-hover:bg-rose-600 sm:size-16"><x-icon :name="$icon" class="size-7 sm:size-8" /></span>
                <div>
                    <h3 class="font-display text-xl font-bold tracking-tight text-brand-900 sm:text-2xl">{{ __($title) }}</h3>
                    <p class="mt-2 text-base leading-7 text-slate-700">{{ __($text) }}</p>
                    <button type="button" class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-rose-600 after:absolute after:inset-0 after:rounded-3xl focus-visible:after:outline-2 focus-visible:after:outline-accent" @click="$refs.popup.showModal()" aria-haspopup="dialog">
                        {{ __('Zobraziť detail') }}<x-icon name="chevron-right" class="size-4 transition group-hover:translate-x-1" />
                    </button>
                </div>

                <dialog x-ref="popup" id="popup-{{ $loop->iteration }}"
                        class="m-auto max-h-[92dvh] w-[min(60rem,calc(100%-1.5rem))] cursor-auto overflow-y-auto rounded-[1.75rem] bg-white p-0 text-left text-slate-700 shadow-[0_40px_120px_-20px_rgb(8_17_32/0.6)] outline-none backdrop:bg-brand-950/75 backdrop:backdrop-blur-md lg:overflow-hidden"
                        aria-labelledby="tema-{{ $loop->iteration }}" @click="$event.target === $el && $el.close()">
                    <div class="relative grid grid-cols-1 lg:h-[min(40rem,92dvh)] lg:grid-cols-[21rem_minmax(0,1fr)]">
                        <button type="button" class="absolute top-4 right-4 z-10 flex size-10 items-center justify-center rounded-full bg-white/15 text-white transition hover:rotate-90 hover:bg-rose-600 lg:bg-brand-50 lg:text-brand-900 lg:hover:text-white" @click="$refs.popup.close()">
                            <span class="sr-only">{{ __('Zavrieť') }}</span><x-icon name="x" class="size-5" />
                        </button>

                        {{-- Cover: what the topic is --}}
                        <div class="relative isolate flex flex-col overflow-hidden bg-linear-to-b from-brand-900 to-brand-600 p-7 text-white sm:p-9">
                            <span class="pointer-events-none absolute -right-16 -bottom-16 -z-10 text-white/[0.06]" aria-hidden="true"><x-icon :name="$icon" class="size-72" /></span>
                            <p class="font-display flex items-baseline gap-1.5 tabular-nums" aria-hidden="true">
                                <span class="text-5xl font-bold">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-sm text-brand-300">/ {{ str_pad((string) $loop->count, 2, '0', STR_PAD_LEFT) }}</span>
                            </p>
                            <span class="mt-5 block h-1 w-12 rounded-full bg-rose-500" aria-hidden="true"></span>
                            <h3 id="tema-{{ $loop->iteration }}" class="font-display mt-5 text-3xl leading-tight font-bold tracking-tight text-balance outline-none" tabindex="-1" autofocus>{{ __($title) }}</h3>
                            <p class="mt-4 leading-7 text-brand-100">{{ __($about) }}</p>
                            <div class="mt-8 border-t border-white/15 pt-6 lg:mt-auto">
                                <h4 class="text-xs font-bold tracking-widest text-rose-300 uppercase">{{ __('Ako sa na to zameriame') }}</h4>
                                <ol class="mt-4 flex flex-col gap-3">
                                    @foreach ([['book', 'Výklad', 'na príkladoch z praxe'], ['check-circle', 'Test', 's vysvetlením odpovedí'], ['chart', 'Porovnanie', 'vstupu a výstupu']] as [$stepIcon, $step, $note])
                                        <li class="flex items-center gap-3">
                                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-white/10"><x-icon :name="$stepIcon" class="size-5" /></span>
                                            <p class="text-sm leading-5"><span class="block font-bold">{{ __($step) }}</span><span class="text-brand-200">{{ __($note) }}</span></p>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>

                        <div class="flex min-h-0 flex-col">
                            <div class="min-h-0 flex-1 px-6 py-7 sm:px-9 sm:py-9 lg:overflow-y-auto">
                                <h4 class="font-display pr-12 text-lg font-bold text-brand-900">{{ __('Situácie z práce') }}</h4>
                                <ul class="mt-4 flex flex-col gap-2.5">
                                    @foreach ($situations as $situation)
                                        <li class="rounded-2xl rounded-tl-md bg-slate-100 px-5 py-3.5 leading-7 text-slate-800">{{ __($situation) }}</li>
                                    @endforeach
                                </ul>

                                <h4 class="font-display mt-9 text-lg font-bold text-brand-900">{{ __('Čo sa zamestnanec naučí') }}</h4>
                                <ol class="mt-2 divide-y divide-brand-100">
                                    @foreach ($skills as $skill)
                                        <li class="flex items-center gap-4 py-3.5">
                                            <span class="font-display flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">{{ $loop->iteration }}</span>
                                            <span class="leading-6 font-medium text-brand-900">{{ __($skill) }}</span>
                                        </li>
                                    @endforeach
                                </ol>

                            </div>

                            <div class="sticky bottom-0 flex flex-wrap items-center justify-between gap-3 border-t border-brand-100 bg-white px-6 py-4 sm:px-9">
                                <div class="flex gap-2">
                                    <button type="button" class="flex size-11 items-center justify-center rounded-full border border-brand-200 text-brand-900 transition hover:border-brand-600 hover:bg-brand-600 hover:text-white"
                                            @click="$refs.popup.close(); document.getElementById('popup-{{ $loop->first ? $loop->count : $loop->iteration - 1 }}').showModal()">
                                        <span class="sr-only">{{ __('Predchádzajúca téma') }}</span><x-icon name="chevron-left" class="size-5" />
                                    </button>
                                    <button type="button" class="flex size-11 items-center justify-center rounded-full border border-brand-200 text-brand-900 transition hover:border-brand-600 hover:bg-brand-600 hover:text-white"
                                            @click="$refs.popup.close(); document.getElementById('popup-{{ $loop->last ? 1 : $loop->iteration + 1 }}').showModal()">
                                        <span class="sr-only">{{ __('Ďalšia téma') }}</span><x-icon name="chevron-right" class="size-5" />
                                    </button>
                                </div>
                                <a href="{{ route('site.topic', \App\Support\SiteContent::slug($title)) }}" class="ml-auto text-sm font-bold text-brand-600 underline underline-offset-4 hover:text-rose-600">{{ __('Celá téma') }}</a>
                                        <a href="{{ route('site.contact') }}" class="inline-flex items-center gap-3 rounded-full bg-rose-600 py-1.5 pr-1.5 pl-5 text-sm font-semibold text-white transition hover:bg-rose-700">
                                    {{ __('Mám záujem') }}
                                    <span class="flex size-8 items-center justify-center rounded-full bg-white text-rose-600"><x-icon name="chevron-right" class="size-4" /></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </dialog>
            </li>
        @endforeach
    </ul>
</section>

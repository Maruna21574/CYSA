<x-layouts::app :title="__('Certifikáty')">
    <div class="flex flex-col gap-8">
        <header class="relative overflow-hidden rounded-3xl bg-linear-to-br from-brand-950 via-brand-800 to-brand-500 p-6 text-white shadow-xl shadow-brand-900/25 sm:p-10">
            <span class="absolute -top-20 -right-16 size-72 rounded-full border-[28px] border-white/5" aria-hidden="true"></span>
            <div class="relative flex flex-col items-center gap-6 text-center sm:flex-row sm:text-left">
                <span class="flex size-28 shrink-0 items-center justify-center rounded-full bg-linear-to-br from-amber-300 to-amber-600 shadow-lg ring-8 ring-white/10">
                    <x-icon name="badge" class="size-14" />
                </span>
                <div>
                    <h1 class="text-3xl font-bold sm:text-4xl">{{ __('Moje certifikáty') }}</h1>
                    <p class="mt-2 max-w-xl text-lg text-brand-100">{{ __('Certifikát sa vystaví automaticky, keď splníte podmienky kurzu. Jeho pravosť si môže ktokoľvek overiť.') }}</p>
                    <p class="mt-4 inline-block rounded-full bg-white/15 px-4 py-1.5 text-sm font-bold">{{ __('Získané: :count', ['count' => $certificates->filter->isValid()->count()]) }}</p>
                </div>
            </div>
        </header>

        @if ($certificates->isEmpty() && $inProgress->isEmpty())
            <x-empty-state icon="badge" :title="__('Zatiaľ nemáte žiadne certifikáty')" :description="__('Vaše kurzy zatiaľ nevydávajú certifikát.')" />
        @endif

        @if ($certificates->isNotEmpty())
            <div class="grid gap-6 lg:grid-cols-2">
                @foreach ($certificates as $certificate)
                    {{-- Looks like the printed document: a double frame and a seal. --}}
                    <article class="rounded-3xl bg-white p-3 shadow-xl shadow-brand-900/10">
                        <div @class(['relative flex h-full flex-col items-center gap-3 rounded-2xl border-4 border-double p-7 text-center', 'border-amber-400 bg-amber-50/50' => $certificate->isValid(), 'border-slate-300 bg-slate-50' => ! $certificate->isValid()])>
                            <span @class(['flex size-16 items-center justify-center rounded-full text-white shadow-md', 'bg-linear-to-br from-amber-300 to-amber-600' => $certificate->isValid(), 'bg-slate-400' => ! $certificate->isValid()])><x-icon name="trophy" class="size-8" /></span>
                            <p class="text-xs font-bold tracking-[0.3em] text-amber-800 uppercase">{{ __('Certifikát') }}</p>
                            <h2 class="text-2xl font-bold text-brand-900">{{ $certificate->course_title }}</h2>
                            <p class="text-sm text-slate-600">{{ __('Vydaný :date', ['date' => $certificate->issued_at->translatedFormat('j. n. Y')]) }}</p>
                            <p class="rounded-lg bg-white px-3 py-1 font-mono text-xs text-slate-600 ring-1 ring-slate-200">{{ $certificate->code }}</p>
                            @if ($certificate->isValid())
                                <div class="mt-auto flex flex-wrap justify-center gap-3 pt-2">
                                    <x-link-button :href="route('certificates.download', $certificate)"><x-icon name="download" class="size-4" />{{ __('Stiahnuť PDF') }}</x-link-button>
                                    <x-link-button variant="secondary" :href="$certificate->verificationUrl()"><x-icon name="eye" class="size-4" />{{ __('Overenie') }}</x-link-button>
                                </div>
                            @else
                                <x-badge color="red">{{ __('Zrušený') }}</x-badge>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @if ($inProgress->isNotEmpty())
            <section aria-labelledby="missing-heading">
                <h2 id="missing-heading" class="text-2xl font-bold text-brand-900">{{ __('Čo vám chýba k certifikátu') }}</h2>
                <p class="mb-4 text-slate-600">{{ __('Kliknite na kurz a pokračujte tam, kde ste skončili.') }}</p>

                <ul class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($inProgress as $item)
                        @php $percent = (int) round((float) ($progress[$item['course']->id] ?? 0)); @endphp
                        <li class="flex flex-col overflow-hidden rounded-3xl border border-brand-100 bg-white shadow-xs transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="relative">
                                <x-course-cover :course="$item['course']" class="aspect-2/1 w-full" />
                                <span class="absolute top-3 right-3 rounded-full bg-white p-2 text-slate-500 shadow-md"><x-icon name="lock" class="size-5" /></span>
                            </div>
                            <div class="flex flex-1 flex-col gap-4 p-5">
                                <h3 class="text-lg font-bold text-brand-900">{{ $item['course']->title }}</h3>
                                <div>
                                    <div class="mb-1 flex justify-between text-xs font-bold text-slate-500 uppercase"><span>{{ __('Lekcie') }}</span><span class="tabular-nums">{{ $percent }} %</span></div>
                                    <div class="h-2.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-linear-to-r from-accent to-emerald-400" style="width: {{ $percent }}%"></div></div>
                                </div>
                                <details class="group text-sm text-slate-700">
                                    <summary class="cursor-pointer font-semibold text-brand-700">{{ __('Zostáva splniť: :count', ['count' => count($item['result']->missing)]) }}</summary>
                                    <ul class="mt-3 flex flex-col gap-2">
                                        @foreach ($item['result']->missing as $condition)
                                            <li class="flex items-start gap-2 rounded-xl bg-slate-50 p-2.5"><span class="mt-0.5 size-4 shrink-0 rounded-full border-2 border-slate-300"></span>{{ $condition }}</li>
                                        @endforeach
                                    </ul>
                                </details>
                                <x-link-button :href="route('courses.show', $item['course'])" class="mt-auto justify-center">{{ $percent > 0 ? __('Pokračovať v kurze') : __('Spustiť kurz') }}</x-link-button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-layouts::app>

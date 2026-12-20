<x-site.layout :title="__($title).' – '.__('školenie pre zamestnancov').' · '.config('app.name')" :description="__($text)" class="pt-20">
    <x-site.detail-hero parent-route="site.courses" :parent-label="__('Kurzy')" :kicker="__('Téma kurzu')" :title="__($title)" :lead="__($about)" :icon="$icon"
        :tabs="['priklad' => 'Príklad', 'znaky' => 'Varovné znaky', 'postup' => 'Čo urobiť', 'naucite' => 'Čo sa naučíte', 'otazky' => 'Otázky']">
        <div id="priklad" class="relative scroll-mt-40">
            <div class="absolute inset-x-8 -top-4 h-24 rounded-3xl bg-white/70" aria-hidden="true"></div>
            <article class="relative overflow-hidden rounded-3xl bg-white shadow-[0_40px_90px_-30px_rgb(13_27_50/0.45)]">
                <div class="flex items-center justify-between gap-3 border-b border-brand-100 bg-slate-50 px-5 py-3 sm:px-7">
                    <p class="min-w-0 text-xs font-semibold break-words text-slate-500">{{ __($guide['example']['from']) }}</p>
                    <p class="shrink-0 rounded-full bg-brand-100 px-3 py-1 text-xs font-bold text-brand-700">{{ __('Príklad z praxe') }}</p>
                </div>
                <div class="px-5 py-6 sm:px-7 sm:py-8">
                    <h2 class="font-display text-2xl font-bold tracking-tight text-brand-900">{{ __($guide['example']['title']) }}</h2>
                    <p class="mt-4 leading-8 text-slate-700">{{ __($guide['example']['text']) }}</p>
                </div>
                <p class="flex items-center gap-3 bg-rose-600 px-5 py-4 text-sm font-bold text-white sm:px-7"><x-icon name="alert" class="size-5" />{{ __('Toto treba zastaviť včas') }}</p>
            </article>
        </div>
    </x-site.detail-hero>

    <x-site.detail-sections id="znaky" :title="__('Varovné znaky')">
        <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($guide['signs'] as [$signTitle, $signText])
                <li class="reveal group relative overflow-hidden rounded-3xl bg-brand-50 p-6 transition duration-300 hover:bg-brand-600">
                    <span class="font-display absolute -top-3 right-3 text-7xl font-bold text-brand-100 transition group-hover:text-white/10" aria-hidden="true">{{ $loop->iteration }}</span>
                    <span class="relative flex size-12 items-center justify-center rounded-2xl bg-rose-600 text-white"><x-icon name="alert" class="size-6" /></span>
                    <h3 class="relative mt-6 text-lg leading-6 font-bold text-brand-900 transition group-hover:text-white">{{ __($signTitle) }}</h3>
                    <p class="relative mt-2 leading-7 text-slate-700 transition group-hover:text-brand-100">{{ __($signText) }}</p>
                </li>
            @endforeach
        </ul>
    </x-site.detail-sections>

    <div class="bg-[linear-gradient(to_bottom,white,var(--color-brand-50)_8rem,var(--color-brand-50)_calc(100%-8rem),white)]">
        <x-site.detail-sections id="postup" :title="__('Čo urobiť')">
            <ol class="relative mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                <li class="absolute top-7 right-[12%] left-[12%] hidden h-0.5 bg-linear-to-r from-brand-600 via-accent to-rose-600 lg:block" aria-hidden="true"></li>
                @foreach ($guide['actions'] as [$actionTitle, $actionText])
                    <li class="reveal relative flex flex-col items-center text-center">
                        <span @class(['font-display flex size-14 items-center justify-center rounded-full text-xl font-bold text-white ring-8 ring-brand-50', 'bg-rose-600' => $loop->last, 'bg-brand-600' => ! $loop->last])>{{ $loop->iteration }}</span>
                        <div class="mt-5 w-full grow rounded-3xl bg-white p-6 shadow-lg shadow-brand-900/5">
                            <h3 class="text-lg leading-6 font-bold text-brand-900">{{ __($actionTitle) }}</h3>
                            <p class="mt-2 leading-7 text-slate-700">{{ __($actionText) }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </x-site.detail-sections>
    </div>

    <x-site.detail-sections id="naucite" :title="__('Čo sa zamestnanec naučí')">
        <div class="mt-10 grid overflow-hidden rounded-[2rem] shadow-xl shadow-brand-900/10 lg:grid-cols-2">
            <div class="bg-brand-600 p-7 text-white sm:p-10">
                <h3 class="text-sm font-bold tracking-widest text-rose-300 uppercase">{{ __('Situácie z práce') }}</h3>
                <ul class="mt-5 flex flex-col gap-3">
                    @foreach ($situations as $situation)
                        <li class="rounded-2xl rounded-tl-md bg-white/10 px-5 py-4 leading-7">{{ __($situation) }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="bg-white p-7 sm:p-10">
                <h3 class="text-sm font-bold tracking-widest text-rose-600 uppercase">{{ __('Po kurze dokáže') }}</h3>
                <ul class="mt-3 divide-y divide-brand-100">
                    @foreach ($skills as $skill)
                        <li class="flex items-center gap-4 py-4">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-600 text-white"><x-icon name="check" class="size-4" /></span>
                            <span class="leading-7 font-medium text-brand-900">{{ __($skill) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </x-site.detail-sections>

    <x-site.detail-sections id="otazky" :title="__('Časté otázky')">
        <x-site.questions :items="$guide['faq']" />
    </x-site.detail-sections>

    <nav class="mx-auto max-w-4xl px-5 pb-16 text-center sm:px-8" aria-labelledby="dalsie">
        <h2 id="dalsie" class="font-display text-2xl font-bold text-brand-900">{{ __('Ďalšie témy') }}</h2>
        <ul class="mt-5 flex flex-wrap justify-center gap-3">
            @foreach ($others as [$otherIcon, $otherTitle])
                <li><a href="{{ route('site.topic', \App\Support\SiteContent::slug($otherTitle)) }}" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-brand-50 px-5 text-sm font-semibold text-brand-900 transition hover:bg-brand-600 hover:text-white"><x-icon :name="$otherIcon" class="size-4" />{{ __($otherTitle) }}</a></li>
            @endforeach
        </ul>
    </nav>

    <x-site.cta />
</x-site.layout>

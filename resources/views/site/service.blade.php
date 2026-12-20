<x-site.layout :title="__($title).' – '.__($audience).' · '.config('app.name')" :description="__($guide['lead'])" class="pt-20">
    <x-site.detail-hero parent-route="site.services" :parent-label="__('Služby')" :kicker="__($audience)" :title="__($title)" :lead="__($guide['lead'])" :icon="$icon"
        :tabs="['moznosti' => 'Čo získate', 'postup' => 'Ako to prebieha', 'otazky' => 'Otázky']">
        {{-- Illustration of the overview in the application, with made-up numbers. --}}
        <div class="relative" aria-hidden="true">
            <div class="absolute inset-x-8 -top-4 h-24 rounded-3xl bg-white/70"></div>
            <div class="relative rounded-3xl bg-white p-6 shadow-[0_40px_90px_-30px_rgb(13_27_50/0.45)] sm:p-8">
                <div class="flex items-center justify-between gap-3">
                    <p class="min-w-0 font-bold text-brand-900">{{ __($guide['panel']['title']) }}</p>
                    <p class="shrink-0 rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-slate-500">{{ __('Ukážka') }}</p>
                </div>
                <ul class="mt-6 flex flex-col gap-5">
                    @foreach ($guide['panel']['rows'] as [$row, $percent])
                        <li>
                            <p class="flex justify-between gap-3 text-sm font-semibold text-slate-700"><span>{{ __($row) }}</span><span class="tabular-nums">{{ $percent }} %</span></p>
                            <div class="mt-2 h-3 overflow-hidden rounded-full bg-brand-50">
                                <div @class(['h-full rounded-full', 'bg-brand-600' => $percent >= 80, 'bg-accent' => $percent >= 60 && $percent < 80, 'bg-rose-500' => $percent < 60]) style="width: {{ $percent }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </x-site.detail-hero>

    <x-site.detail-sections id="moznosti" :title="__('Čo získate')">
        <ul class="mt-10 grid gap-5 md:grid-cols-2">
            @foreach ($guide['features'] as [$featureIcon, $featureTitle, $featureText])
                <li class="reveal flex gap-5 rounded-3xl border-2 border-brand-100 p-6 transition hover:border-brand-600 hover:shadow-xl hover:shadow-brand-900/10 sm:p-8">
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-brand-600 text-white"><x-icon :name="$featureIcon" class="size-7" /></span>
                    <div class="min-w-0">
                        <h3 class="font-display text-xl font-bold tracking-tight text-brand-900">{{ __($featureTitle) }}</h3>
                        <p class="mt-2 leading-7 text-slate-700">{{ __($featureText) }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </x-site.detail-sections>

    <div class="bg-[linear-gradient(to_bottom,white,var(--color-brand-50)_8rem,var(--color-brand-50)_calc(100%-8rem),white)]">
        <x-site.detail-sections id="postup" :title="__('Ako to prebieha')">
            <ol class="relative mt-12 grid gap-5 lg:grid-cols-3">
                <li class="absolute top-7 right-[16%] left-[16%] hidden h-0.5 bg-linear-to-r from-brand-600 via-accent to-rose-600 lg:block" aria-hidden="true"></li>
                @foreach ($guide['steps'] as [$stepTitle, $stepText])
                    <li class="reveal relative flex flex-col items-center text-center">
                        <span @class(['font-display flex size-14 items-center justify-center rounded-full text-xl font-bold text-white ring-8 ring-brand-50', 'bg-rose-600' => $loop->last, 'bg-brand-600' => ! $loop->last])>{{ $loop->iteration }}</span>
                        <div class="mt-5 w-full grow rounded-3xl bg-white p-6 shadow-lg shadow-brand-900/5">
                            <h3 class="text-lg font-bold text-brand-900">{{ __($stepTitle) }}</h3>
                            <p class="mt-2 leading-7 text-slate-700">{{ __($stepText) }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </x-site.detail-sections>
    </div>

    <x-site.detail-sections id="otazky" :title="__('Časté otázky')">
        <x-site.questions :items="$guide['faq']" />
    </x-site.detail-sections>

    <nav class="mx-auto max-w-4xl px-5 pb-16 text-center sm:px-8" aria-labelledby="dalsie">
        <h2 id="dalsie" class="font-display text-2xl font-bold text-brand-900">{{ __('Ďalšie služby') }}</h2>
        <ul class="mt-5 flex flex-wrap justify-center gap-3">
            @foreach ($others as [$otherIcon, $otherAudience, $otherTitle])
                <li><a href="{{ route('site.service', \App\Support\SiteContent::slug($otherAudience)) }}" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-brand-50 px-5 text-sm font-semibold text-brand-900 transition hover:bg-brand-600 hover:text-white"><x-icon :name="$otherIcon" class="size-4" />{{ __($otherAudience) }}</a></li>
            @endforeach
        </ul>
    </nav>

    <x-site.cta />
</x-site.layout>

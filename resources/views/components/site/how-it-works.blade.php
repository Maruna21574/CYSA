@props(['heading' => 'h2'])

@php
    $steps = \App\Support\SiteContent::steps();
    $features = \App\Support\SiteContent::features();
@endphp

{{-- How it works + features --}}
<section id="ako-to-funguje" class="mx-auto max-w-7xl scroll-mt-20 px-5 py-24 sm:px-8 lg:py-32" aria-labelledby="postup-nadpis">
    <{{ $heading }} id="postup-nadpis" class="reveal font-display text-center text-4xl font-bold tracking-tight text-brand-900 sm:text-5xl lg:text-6xl">{{ __('Ako to funguje') }}</{{ $heading }}>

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

    <div class="reveal mt-24 rounded-[2rem] border-2 border-brand-100 bg-white p-8 shadow-xl shadow-brand-900/10 sm:p-12">
        <h3 class="font-display text-2xl font-bold tracking-tight text-brand-900 sm:text-3xl">{{ __('Všetko, čo vaša firma potrebuje, na jednom mieste') }}</h3>
        <ul class="mt-8 grid gap-x-8 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $feature)
                <li class="flex items-center gap-4 text-lg leading-7 font-medium text-brand-900">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-600 text-white"><x-icon name="check" class="size-4" /></span>{{ __($feature) }}
                </li>
            @endforeach
        </ul>
    </div>
</section>

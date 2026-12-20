@props(['heading' => 'h2'])

@php $services = \App\Support\SiteContent::services(); @endphp

{{-- Services: an asymmetric grid; the whole card is clickable through the button's stretched hit area --}}
<section id="sluzby" class="mx-auto max-w-7xl scroll-mt-20 px-5 py-24 sm:px-8 lg:py-32" aria-labelledby="sluzby-nadpis">
    <div class="reveal flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
        <div>
            <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-rose-600 uppercase"><span class="h-0.5 w-10 bg-rose-600"></span>{{ __('Služby') }}</p>
            <{{ $heading }} id="sluzby-nadpis" class="font-display mt-4 text-4xl font-bold tracking-tight text-brand-900 sm:text-5xl lg:text-6xl">{{ __('Pre koho je CYSA') }}</{{ $heading }}>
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
                    <a href="{{ route('site.service', \App\Support\SiteContent::slug($audience)) }}" class="mt-auto inline-flex items-center gap-3 rounded-full bg-rose-600 py-2 pr-2 pl-6 font-semibold text-white shadow-lg shadow-rose-600/30 transition group-hover:bg-rose-700 after:absolute after:inset-0 after:z-10 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                        {{ __('Zistiť viac') }}<span class="sr-only">: {{ __($title) }}</span>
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
                    <span class="absolute -top-6 -right-6 text-brand-100 max-sm:hidden" aria-hidden="true"><x-icon :name="$icon" class="size-40" /></span>
                @endif
            </article>
        @endforeach
    </div>
</section>

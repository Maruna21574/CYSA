<x-site.layout
    :title="config('app.name').' · '.__('Kybernetická bezpečnosť pre firmy a organizácie')"
    :description="__('CYSA – online vzdelávacia platforma kybernetickej bezpečnosti pre firmy a organizácie. Kurzy, testy a certifikáty pre zamestnancov – phishing, heslá, GDPR a ďalšie základy.')"
>
        {{-- Hero --}}
        <section class="relative isolate flex min-h-[min(100svh,58rem)] items-center overflow-hidden bg-linear-to-b from-brand-100 via-brand-50 to-white pt-28 pb-20 text-brand-900">
            <canvas data-hero-canvas class="max-sm:opacity-0 absolute inset-0 -z-10 size-full [mask-image:linear-gradient(to_bottom,black_65%,transparent)]" aria-hidden="true"></canvas>

            <div class="mx-auto grid w-full max-w-7xl items-center gap-16 px-5 sm:px-8 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-6">
                    <h1 class="font-display text-[clamp(2.25rem,11.5vw,3rem)] leading-[1.1] font-bold tracking-tight sm:text-6xl xl:text-7xl">
                        <span class="rise block [--delay:.1s]">{{ __('Kybernetická') }}</span>
                        <span class="rise block [--delay:.22s]"><span class="underline decoration-accent decoration-4 underline-offset-8">{{ __('bezpečnosť') }}</span> {{ __('pre') }}</span>
                        <span class="rise block [--delay:.34s]"><span class="underline decoration-accent decoration-4 underline-offset-8">{{ __('firmy') }}</span></span>
                    </h1>
                    <p class="rise mt-8 max-w-lg text-lg leading-8 text-slate-700 [--delay:.55s]">
                        <strong class="font-semibold text-brand-900">{{ __('Pre zamestnancov firiem a organizácií.') }}</strong>
                        {{ __('Online kurzy kybernetickej bezpečnosti, testy s okamžitým vyhodnotením a certifikáty o absolvovaní.') }}
                    </p>
                    <div class="rise mt-10 flex flex-col gap-3 sm:flex-row sm:items-center [--delay:.7s]">
                        <a href="{{ route('site.contact') }}" class="group inline-flex items-center justify-between gap-5 rounded-full bg-brand-600 py-2 pr-2 pl-7 font-semibold text-white shadow-xl shadow-brand-900/25 transition hover:bg-brand-800 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                            {{ __('Chcem ukážku') }}
                            <span class="flex size-11 items-center justify-center rounded-full bg-rose-600 text-white transition group-hover:translate-x-0.5"><x-icon name="chevron-right" class="size-5" /></span>
                        </a>
                        <a href="{{ route('site.courses') }}" class="inline-flex min-h-15 items-center justify-center rounded-full bg-white px-7 font-semibold text-brand-900 ring-1 ring-brand-200 transition ring-inset hover:ring-2 hover:ring-brand-600 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                            {{ __('Pozrieť témy kurzov') }}
                        </a>
                    </div>
                </div>

                <x-phishing-demo class="rise mx-auto w-full max-w-lg lg:col-span-6 [--delay:.4s]" />
            </div>
        </section>

        <x-site.overview />

        <x-site.mail-test />

        <x-site.cta />
</x-site.layout>

@props(['heading' => 'h2'])

@php $subjects = \App\Http\Controllers\LandingController::SUBJECTS; @endphp

{{-- Contact --}}
<section id="kontakt" class="scroll-mt-20 px-3 pb-3 sm:px-5 sm:pb-5" aria-labelledby="kontakt-nadpis">
    <div class="relative isolate overflow-hidden rounded-[2.5rem] bg-brand-600 py-20 text-white lg:py-28">
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute -top-40 -left-40 size-[32rem] rounded-full border-[5rem] border-white/5"></div>
            <div class="absolute -right-32 -bottom-52 size-[34rem] rounded-full bg-rose-600/40 blur-3xl"></div>
        </div>

        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-5">
            <div class="reveal lg:col-span-2">
                <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-rose-300 uppercase"><span class="h-0.5 w-10 bg-rose-400"></span>{{ __('Kontakt') }}</p>
                <{{ $heading }} id="kontakt-nadpis" class="font-display mt-4 text-4xl font-bold tracking-tight text-balance sm:text-5xl">{{ __('Máte záujem alebo otázku?') }}</{{ $heading }}>
                <p class="mt-6 text-lg leading-8 text-brand-100">{{ __('Chcete platformu vyskúšať vo vašej firme alebo máte otázku ku kurzom? Napíšte nám – ozveme sa čo najskôr.') }}</p>

                <ul class="mt-10 flex flex-col gap-4">
                    @if (config('cysa.contact_email'))
                        <li>
                            <a href="mailto:{{ config('cysa.contact_email') }}" class="group flex items-center gap-4 rounded-full bg-white/10 p-2 pr-6 transition hover:bg-white hover:text-brand-900">
                                <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white"><x-icon name="mail" class="size-5" /></span>
                                <span class="min-w-0 font-semibold break-all">{{ config('cysa.contact_email') }}</span>
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('certificates.verify') }}" class="group flex items-center gap-4 rounded-full bg-white/10 p-2 pr-6 transition hover:bg-white hover:text-brand-900">
                            <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-accent text-white"><x-icon name="badge" class="size-5" /></span>
                            <span class="font-semibold">{{ __('Overenie certifikátu') }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="reveal rounded-[2rem] bg-white p-6 text-slate-900 shadow-2xl sm:p-10 lg:col-span-3">
                @if (session('contact_sent'))
                    <div class="flex flex-col items-center py-10 text-center" role="status">
                        <span class="rounded-full bg-brand-50 p-3 text-brand-600"><x-icon name="check" class="size-8" /></span>
                        <p class="mt-4 text-xl font-bold">{{ __('Ďakujeme, správa bola odoslaná.') }}</p>
                        <p class="mt-1 text-slate-600">{{ __('Ozveme sa vám čo najskôr.') }}</p>
                    </div>
                @else
                    <h3 class="font-display text-2xl font-bold text-brand-900">{{ __('Napíšte nám') }}</h3>
                    <p class="mt-1 mb-6 text-sm text-slate-500">{{ __('Polia označené ako nepovinné nemusíte vypĺňať.') }}</p>
                    @if (session('error'))
                        <p class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">{{ session('error') }}</p>
                    @endif
                    <form method="POST" action="{{ route('contact.store') }}" class="grid gap-4 sm:grid-cols-2">
                        @csrf
                        {{-- Honeypot for bots - hidden from people and screen readers --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <x-form.input name="name" :label="__('Meno a priezvisko')" required maxlength="100" autocomplete="name" />
                        <x-form.input name="email" type="email" :label="__('E-mail')" required maxlength="255" autocomplete="email" />
                        <x-form.input name="organization" :label="__('Firma / organizácia (nepovinné)')" maxlength="150" autocomplete="organization" />
                        <x-form.select name="subject" :label="__('Téma')" :options="collect($subjects)->map(fn ($label) => __($label))->all()" required />
                        <div class="sm:col-span-2">
                            <x-form.textarea name="message" :label="__('Správa')" rows="5" required maxlength="3000" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-form.checkbox name="consent" :label="__('Súhlasím so spracovaním uvedených údajov na účel odpovede na moju správu.')" />
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="group flex w-full items-center justify-between gap-4 rounded-full bg-brand-600 py-2 pr-2 pl-7 font-semibold text-white transition hover:bg-brand-800 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                                {{ __('Odoslať správu') }}
                                <span class="flex size-11 items-center justify-center rounded-full bg-rose-600 transition group-hover:translate-x-0.5"><x-icon name="chevron-right" class="size-5" /></span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</section>

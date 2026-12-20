{{-- Animated example: the pointer heads for the button, the warning signs surface, the message is judged --}}
<div {{ $attributes->class('relative') }} role="img" aria-label="{{ __('Ukážka phishingového e-mailu s vyznačenými varovnými znakmi: podozrivý odosielateľ, nátlak a falošný odkaz.') }}">
    <div aria-hidden="true">
        <div class="absolute inset-x-8 -top-4 h-24 rounded-3xl bg-white/70"></div>
        <div class="absolute -inset-6 rounded-full bg-accent/20 blur-3xl"></div>

        <div class="relative overflow-hidden rounded-3xl bg-white text-slate-800 shadow-[0_40px_90px_-30px_rgb(13_27_50/0.45)] ring-1 ring-brand-100">
            <div class="scanner pointer-events-none absolute inset-x-0 z-10 h-24 -translate-y-full border-b-2 border-accent bg-gradient-to-t from-accent/20 to-transparent"></div>

            <div class="flex items-center gap-2 border-b border-slate-100 bg-slate-50 px-5 py-3">
                <span class="size-2.5 rounded-full bg-slate-300"></span>
                <span class="size-2.5 rounded-full bg-slate-300"></span>
                <span class="size-2.5 rounded-full bg-slate-300"></span>
                <span class="ml-3 text-xs font-medium text-slate-500">{{ __('Doručená pošta') }}</span>
            </div>

            <div class="px-6 pt-5 sm:px-8">
                <p class="text-xl font-bold tracking-tight">{{ __('Váš účet bude zablokovaný') }}</p>
                <div class="mt-4 flex items-start gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">VB</span>
                    <div class="min-w-0 text-sm">
                        <p class="font-semibold">{{ __('Vaša banka') }}</p>
                        <p class="truncate text-slate-500"><span class="flag-1">podpora@banka-0verenie.example</span></p>
                        <p class="appear-1 mt-1.5 text-xs font-semibold text-rose-600">↑ {{ __('Nula namiesto písmena O') }}</p>
                    </div>
                </div>

                <p class="mt-4 text-sm leading-7 text-slate-600">{{ __('Zaznamenali sme neobvyklú aktivitu. Ak svoj účet') }} <span class="flag-2 text-slate-900">{{ __('neoveríte do 2 hodín') }}</span>{{ __(', natrvalo ho zablokujeme.') }}</p>
                <p class="appear-2 mt-1 text-xs font-semibold text-rose-600">↑ {{ __('Nátlak, aby ste nepremýšľali') }}</p>

                <div class="relative mt-5 pb-14">
                    <span class="inline-block rounded-full bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white">{{ __('Overiť účet') }}</span>
                    <div class="appear-3 absolute bottom-2 left-0 max-w-full rounded-lg bg-slate-900 px-3 py-1.5 text-xs text-white shadow-lg">
                        <span class="font-mono">http://203.0.113.7/prihlasenie</span>
                        <span class="ml-2 font-semibold text-rose-400">{{ __('cudzia adresa') }}</span>
                    </div>
                    <svg class="pointer-move absolute top-5 left-24 size-7 drop-shadow-md" viewBox="0 0 24 24" fill="#fff" stroke="#0d1b32" stroke-width="1.5" stroke-linejoin="round">
                        <path d="M5 3l14 8-6.2 1.4L9.6 19z" />
                    </svg>
                </div>
            </div>

            <div class="verdict flex items-center gap-3 bg-rose-600 px-6 py-4 text-white sm:px-8">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-white/20"><x-icon name="alert" class="size-5" /></span>
                <p class="text-sm leading-5"><span class="block font-bold">{{ __('Phishing odhalený') }}</span><span class="text-rose-100">{{ __('Tri varovné znaky. Neklikať, nahlásiť.') }}</span></p>
            </div>
        </div>
    </div>
</div>

<section class="px-3 pb-3 sm:px-5 sm:pb-5">
    <div class="reveal mx-auto flex max-w-7xl flex-col items-center gap-6 rounded-[2rem] bg-brand-600 px-6 py-14 text-center text-white sm:px-10">
        <h2 class="font-display text-3xl font-bold tracking-tight text-balance sm:text-4xl">{{ __('Chcete to vyskúšať vo vašej firme?') }}</h2>
        <p class="max-w-xl text-lg leading-8 text-brand-100">{{ __('Napíšte nám – ozveme sa čo najskôr a pripravíme prístup.') }}</p>
        <a href="{{ route('site.contact') }}" class="group inline-flex items-center gap-4 rounded-full bg-white py-2 pr-2 pl-7 font-semibold text-brand-900 transition hover:bg-brand-50 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
            {{ __('Napíšte nám') }}
            <span class="flex size-11 items-center justify-center rounded-full bg-rose-600 text-white transition group-hover:translate-x-0.5"><x-icon name="chevron-right" class="size-5" /></span>
        </a>
    </div>
</section>

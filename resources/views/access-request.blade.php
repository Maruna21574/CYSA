<x-layouts::guest :title="__('Požiadať o prístup')">
    @if (session('contact_sent'))
        <div class="flex flex-col items-center py-6 text-center" role="status">
            <span class="rounded-full bg-brand-50 p-3 text-brand-600"><x-icon name="check" class="size-8" /></span>
            <p class="mt-4 text-xl font-bold text-brand-900">{{ __('Ďakujeme, žiadosť bola odoslaná.') }}</p>
            <p class="mt-1 text-slate-600">{{ __('Ozveme sa vám čo najskôr.') }}</p>
        </div>
    @else
        <h1 class="font-display text-3xl font-bold tracking-tight text-brand-900">{{ __('Požiadať o prístup') }}</h1>
        <p class="mt-2 text-sm text-slate-600">{{ __('Napíšte nám o vašej firme. Ozveme sa vám a pripravíme účty.') }}</p>

        @if (session('error'))
            <p class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('contact.store') }}" class="mt-6 flex flex-col gap-4">
            @csrf
            <input type="hidden" name="source" value="access">
            <input type="hidden" name="subject" value="demo">
            {{-- Honeypot for bots - hidden from people and screen readers --}}
            <div class="hidden" aria-hidden="true">
                <label for="website">Website</label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>

            <x-form.input name="name" :label="__('Meno a priezvisko')" required maxlength="100" autocomplete="name" />
            <x-form.input name="email" type="email" :label="__('Pracovný e-mail')" required maxlength="255" autocomplete="email" />
            <x-form.input name="organization" :label="__('Firma / organizácia (nepovinné)')" maxlength="150" autocomplete="organization" />
            <x-form.textarea name="message" :label="__('Správa')" rows="4" required minlength="10" maxlength="3000" :placeholder="__('Napríklad koľko zamestnancov chcete vyškoliť.')" />
            <x-form.checkbox name="consent" :label="__('Súhlasím so spracovaním uvedených údajov na účel odpovede na moju správu.')" />

            <x-button class="min-h-12 w-full">{{ __('Odoslať žiadosť') }}</x-button>
        </form>
    @endif

    <p class="mt-6 text-center text-sm text-slate-600">
        {{ __('Už účet máte?') }}
        <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:underline">{{ __('Prihlásiť sa') }}</a>
    </p>
</x-layouts::guest>

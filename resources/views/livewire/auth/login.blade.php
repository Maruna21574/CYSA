<div>
    <h1 class="font-display text-3xl font-bold tracking-tight text-brand-900">{{ __('Prihlásenie') }}</h1>
    <p class="mt-2 text-sm text-slate-600">{{ __('Prihláste sa účtom, ktorý vám vytvorila vaša firma.') }}</p>

    <form wire:submit="login" class="mt-7 flex flex-col gap-5" novalidate>
        <x-form.input name="email" type="email" :label="__('E-mail')" wire:model="email" autocomplete="username" class="min-h-12" required autofocus />

        <div class="relative" x-data="{ visible: false }">
            <x-form.input name="password" type="password" x-bind:type="visible ? 'text' : 'password'" :label="__('Heslo')" wire:model="password" autocomplete="current-password" class="min-h-12 pr-24" required />

            <button type="button" x-on:click="visible = ! visible" :aria-pressed="visible" class="absolute top-6 right-1.5 flex h-12 items-center px-2.5 text-xs font-bold text-brand-600 hover:text-rose-600">
                <span x-show="! visible">{{ __('Zobraziť') }}</span>
                <span x-show="visible" x-cloak>{{ __('Skryť') }}</span>
            </button>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
            <label for="remember" class="flex items-center gap-2 text-sm text-slate-700">
                <input id="remember" type="checkbox" wire:model="remember" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-600">
                {{ __('Zapamätať si ma') }}
            </label>

            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-brand-700 hover:text-rose-600 hover:underline">{{ __('Zabudnuté heslo?') }}</a>
        </div>

        <x-button class="min-h-12 w-full">
            <span wire:loading.remove wire:target="login">{{ __('Prihlásiť sa') }}</span>
            <span wire:loading wire:target="login">{{ __('Prihlasujem…') }}</span>
        </x-button>
    </form>

    <div class="mt-7 border-t border-brand-100 pt-6 text-center">
        <p class="text-sm font-semibold text-brand-900">{{ __('Nemáte ešte účet?') }}</p>
        <p class="mt-1 text-sm text-slate-600">{{ __('Neváhajte sa nám ozvať a pripravíme prístup pre vašu firmu.') }}</p>
        <a href="{{ route('access.request') }}" class="mt-4 flex min-h-12 items-center justify-center gap-2 rounded-full border-2 border-brand-600 px-5 text-sm font-semibold text-brand-600 transition hover:bg-brand-600 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
            {{ __('Požiadať o prístup') }}<x-icon name="chevron-right" class="size-4" />
        </a>
    </div>
</div>

@props(['user'])

@php($other = $user->canTeach() ? ['zamestnanec', __('Pohľad zamestnanca')] : ['admin', __('Pohľad administrátora')])

<div data-demo-bar class="flex flex-wrap items-center gap-x-4 gap-y-2 bg-brand-900 px-4 py-2.5 text-sm text-white sm:px-6 lg:px-8" role="status">
    <p class="min-w-0 flex-1 basis-64">
        <strong class="mr-1 rounded-md bg-rose-600 px-2 py-0.5 text-xs font-bold uppercase">{{ __('Ukážka') }}</strong>
        {{ $user->canTeach()
            ? __('Prezeráte vzorovú firmu ako administrátor. Úpravy sú vypnuté.')
            : __('Študujte a skúšajte testy. Skúšobný účet sa po niekoľkých hodinách zmaže.') }}
    </p>

    <div class="flex flex-wrap items-center gap-2">
        <form method="POST" action="{{ route('demo.start', $other[0]) }}">
            @csrf
            <button type="submit" class="rounded-lg bg-white px-3 py-1.5 text-xs font-bold text-brand-900 hover:bg-brand-50">{{ $other[1] }}</button>
        </form>
        <a href="{{ route('access.request') }}" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-bold hover:bg-rose-700">{{ __('Chcem to pre firmu') }}</a>
        <form method="POST" action="{{ route('demo.leave') }}">
            @csrf
            <button type="submit" class="rounded-lg px-2 py-1.5 text-xs font-semibold text-brand-100 hover:text-white">{{ __('Ukončiť') }}</button>
        </form>
    </div>
</div>

@props(['role', 'primary' => true])

{{-- Opens the demo in a new tab, so the visitor keeps this page. --}}
<form method="POST" action="{{ route('demo.start', $role) }}" target="_blank" {{ $attributes }}>
    @csrf
    <button type="submit" @class([
        'group inline-flex w-full items-center justify-between gap-4 rounded-full py-2 pr-2 pl-6 font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-600',
        'bg-brand-600 text-white shadow-xl shadow-brand-900/25 hover:bg-brand-800' => $primary,
        'border border-brand-200 bg-white text-brand-900 hover:border-brand-600' => ! $primary,
    ])>
        {{ $slot }}
        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white transition group-hover:translate-x-0.5"><x-icon name="chevron-right" class="size-5" /></span>
        <span class="sr-only">{{ __('(otvorí sa na novej karte)') }}</span>
    </button>
</form>

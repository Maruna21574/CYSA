@props(['items'])

<div class="mx-auto mt-10 flex max-w-3xl flex-col gap-3">
    @foreach ($items as [$question, $answer])
        <details class="reveal group rounded-3xl border-2 border-brand-100 transition open:border-brand-600">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 text-lg font-bold text-brand-900 sm:px-7 [&::-webkit-details-marker]:hidden">
                {{ __($question) }}
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white transition group-open:rotate-90"><x-icon name="chevron-right" class="size-5" /></span>
            </summary>
            <p class="px-5 pb-6 leading-7 text-slate-700 sm:px-7">{{ __($answer) }}</p>
        </details>
    @endforeach
</div>

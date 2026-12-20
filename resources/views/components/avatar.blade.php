@props(['name'])

{{-- Initials of a person, organization or department. --}}
<span {{ $attributes->class('flex size-10 shrink-0 items-center justify-center rounded-xl bg-linear-to-br from-brand-600 to-brand-500 text-xs font-bold text-white') }} aria-hidden="true">{{ \Illuminate\Support\Str::of($name)->explode(' ')->filter()->take(2)->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))->join('') }}</span>

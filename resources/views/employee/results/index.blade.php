@php
    $trim = fn ($number) => rtrim(rtrim(number_format((float) $number, 1, ',', ''), '0'), ',');
@endphp

<x-layouts::app :title="__('Moje výsledky')">
    <div class="flex flex-col gap-8">
        <header class="relative overflow-hidden rounded-3xl bg-linear-to-br from-brand-950 via-brand-800 to-brand-500 p-6 text-white shadow-xl shadow-brand-900/25 sm:p-10">
            <span class="absolute -top-20 -right-16 size-72 rounded-full border-[28px] border-white/5" aria-hidden="true"></span>
            <div class="relative">
                <h1 class="text-3xl font-bold sm:text-4xl">{{ __('Moje výsledky') }}</h1>
                <p class="mt-2 text-lg text-brand-100">{{ __('Ako sa vám darí v testoch.') }}</p>

                <dl class="mt-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
                    @foreach ([
                        ['chart', $scored->isEmpty() ? '–' : $trim($scored->avg('percentage')).' %', __('priemerná úspešnosť')],
                        ['trophy', $scored->isEmpty() ? '–' : $trim($scored->max('percentage')).' %', __('najlepší výsledok')],
                        ['check-circle', $scored->where('passed', true)->unique('quiz_id')->count(), __('úspešných testov')],
                        ['switch', $attempts->total(), __('pokusov spolu')],
                    ] as [$icon, $value, $label])
                        <div class="rounded-2xl bg-white/10 p-4 sm:p-5">
                            <x-icon :name="$icon" class="size-6 text-amber-300" />
                            <dd class="mt-2 text-2xl font-bold whitespace-nowrap tabular-nums sm:text-3xl">{{ $value }}</dd>
                            <dt class="text-xs font-semibold text-brand-200 uppercase">{{ $label }}</dt>
                        </div>
                    @endforeach
                </dl>
            </div>
        </header>

        @if ($attempts->isEmpty())
            <div class="rounded-3xl border-2 border-dashed border-brand-200 bg-white p-10 text-center">
                <span class="mx-auto flex size-20 items-center justify-center rounded-full bg-brand-50 text-brand-600"><x-icon name="chart" class="size-10" /></span>
                <h2 class="mt-4 text-2xl font-bold text-brand-900">{{ __('Zatiaľ žiadne výsledky') }}</h2>
                <p class="mt-1 text-slate-600">{{ __('Po absolvovaní prvého testu tu uvidíte svoje výsledky.') }}</p>
                <x-link-button :href="route('employee.courses.index')" class="mt-5">{{ __('Moje kurzy') }}</x-link-button>
            </div>
        @else
            @if ($scored->count() > 1)
                <section class="rounded-3xl border border-brand-100 bg-white p-6 shadow-xs" aria-labelledby="trend-heading">
                    <h2 id="trend-heading" class="text-xl font-bold text-brand-900">{{ __('Posledné pokusy') }}</h2>
                    <p class="text-sm text-slate-600">{{ __('Zelená znamená splnené, červená nesplnené.') }}</p>
                    <ol class="mt-5 flex h-48 items-end gap-2 sm:gap-4">
                        @foreach ($scored->take(12)->reverse() as $attempt)
                            <li class="flex h-full max-w-20 flex-1 flex-col items-center justify-end gap-1" title="{{ $attempt->quiz->title }}">
                                <span class="text-xs font-bold text-brand-900 tabular-nums">{{ $trim($attempt->percentage) }} %</span>
                                <span @class(['w-full rounded-t-xl bg-linear-to-t', 'from-emerald-600 to-emerald-400' => $attempt->passed, 'from-rose-600 to-rose-400' => ! $attempt->passed]) style="height: {{ max(3, (float) $attempt->percentage * 0.8) }}%"></span>
                                <span class="text-[0.65rem] text-slate-500">{{ $attempt->started_at->translatedFormat('j. n.') }}</span>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif

            <section aria-labelledby="history-heading">
                <h2 id="history-heading" class="mb-4 text-2xl font-bold text-brand-900">{{ __('História pokusov') }}</h2>
                <ul class="flex flex-col gap-4">
                    @foreach ($attempts as $attempt)
                        @php $visible = ! $attempt->isInProgress() && $attempt->scoreIsVisible(); @endphp
                        <li class="flex flex-col gap-4 rounded-3xl border border-brand-100 bg-white p-4 shadow-xs transition hover:-translate-y-0.5 hover:shadow-lg sm:flex-row sm:items-center">
                            @if ($attempt->quiz->course)
                                <x-course-cover :course="$attempt->quiz->course" class="aspect-2/1 w-full shrink-0 rounded-2xl sm:w-40" />
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="text-lg font-bold text-brand-900">{{ $attempt->quiz->title }}</p>
                                <p class="text-sm text-slate-600">{{ $attempt->quiz->course?->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $attempt->started_at->translatedFormat('j. n. Y H:i') }} · {{ __('pokus č. :n', ['n' => $attempt->attempt_number]) }}</p>
                            </div>

                            @if ($visible)
                                <div class="relative size-20 shrink-0 self-center">
                                    <svg viewBox="0 0 36 36" class="size-full -rotate-90" aria-hidden="true">
                                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#e2e8f0" stroke-width="3.2" />
                                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="{{ $attempt->passed ? '#059669' : '#e11d48' }}" stroke-width="3.2" stroke-linecap="round" class="score-ring" stroke-dasharray="100" stroke-dashoffset="{{ 100 - (float) $attempt->percentage }}" />
                                    </svg>
                                    <span class="absolute inset-0 flex items-center justify-center text-sm font-bold text-brand-900 tabular-nums">{{ $trim($attempt->percentage) }} %</span>
                                </div>
                            @else
                                <x-badge :color="$attempt->isInProgress() ? 'amber' : 'slate'">{{ $attempt->isInProgress() ? __('Prebieha') : __('Čaká na zverejnenie') }}</x-badge>
                            @endif

                            <x-link-button variant="secondary" :href="route('attempts.show', $attempt)" class="justify-center sm:w-32">{{ __('Detail') }}</x-link-button>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4">{{ $attempts->links() }}</div>
            </section>
        @endif
    </div>
</x-layouts::app>

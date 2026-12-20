@php
    use App\Gamification\GamificationService as Points;

    $level = max(1, (int) $stats->level);
    $xp = (int) $stats->xp_total;
    $from = Points::xpForLevel($level);
    $to = Points::xpForLevel($level + 1);
    $progress = max(0, min(100, ($xp - $from) / ($to - $from) * 100));
    $streak = $stats->activeStreak();

    // Every badge has its own colour once it is earned.
    $colours = [
        'first_pass' => 'from-emerald-400 to-emerald-700',
        'perfect_score' => 'from-fuchsia-400 to-purple-700',
        'phishing_expert' => 'from-rose-400 to-rose-700',
        'password_pro' => 'from-sky-400 to-blue-700',
        'five_courses' => 'from-amber-300 to-amber-600',
        'streak_7' => 'from-orange-400 to-red-600',
        'first_certificate' => 'from-teal-300 to-cyan-700',
    ];

    $reasons = [
        'chapter_completed' => [__('Dokončená lekcia'), 'book'],
        'quiz_passed' => [__('Úspešný test'), 'check-circle'],
        'quiz_perfect' => [__('Test bez chyby'), 'sparkles'],
        'course_completed' => [__('Dokončený kurz'), 'trophy'],
        'certificate' => [__('Certifikát'), 'badge'],
        'badge' => [__('Nový odznak'), 'badge'],
    ];
@endphp

<x-layouts::app :title="__('Moje úspechy')">
    <div class="flex flex-col gap-8">
        <header class="relative overflow-hidden rounded-3xl bg-linear-to-br from-brand-950 via-brand-800 to-brand-500 p-6 text-white shadow-xl shadow-brand-900/25 sm:p-10">
            <span class="absolute -top-20 -right-16 size-72 rounded-full border-[28px] border-white/5" aria-hidden="true"></span>
            <span class="absolute -bottom-28 left-1/3 size-72 rounded-full border-[28px] border-white/5" aria-hidden="true"></span>

            <div class="relative flex flex-col items-center gap-8 lg:flex-row">
                <div class="relative size-48 shrink-0">
                    <svg viewBox="0 0 36 36" class="size-full -rotate-90" aria-hidden="true">
                        <circle cx="18" cy="18" r="15.9155" fill="rgb(255 255 255 / 0.07)" stroke="rgb(255 255 255 / 0.15)" stroke-width="2.4" />
                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#fbbf24" stroke-width="2.4" stroke-linecap="round" class="score-ring" stroke-dasharray="100" stroke-dashoffset="{{ 100 - $progress }}" />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-xs font-bold tracking-widest text-brand-200 uppercase">{{ __('Level') }}</span>
                        <span class="text-6xl leading-none font-bold">{{ $level }}</span>
                    </div>
                </div>

                <div class="flex-1 text-center lg:text-left">
                    <h1 class="text-3xl font-bold sm:text-4xl">{{ __('Moje úspechy') }}</h1>
                    <p class="mt-2 text-lg text-brand-100">{{ __('Do levelu :level vám chýba :xp XP.', ['level' => $level + 1, 'xp' => max(0, $to - $xp)]) }}</p>

                    <dl class="mt-6 grid grid-cols-3 gap-3">
                        @foreach ([
                            ['sparkles', $xp, __('bodov XP')],
                            ['badge', $earned->count().' / '.$badges->count(), __('odznakov')],
                            ['fire', $streak, trans_choice('{0} dní v rade|{1} deň v rade|[2,4] dni v rade|[5,*] dní v rade', $streak)],
                        ] as [$icon, $value, $label])
                            <div class="min-w-0 rounded-2xl bg-white/10 px-1.5 py-4 sm:p-4">
                                <x-icon :name="$icon" class="mx-auto size-6 text-amber-300 lg:mx-0" />
                                <dd class="mt-2 text-2xl font-bold tabular-nums sm:text-3xl">{{ $value }}</dd>
                                <dt class="text-[10px] font-semibold break-words text-brand-200 uppercase sm:text-xs">{{ $label }}</dt>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </header>

        <section class="rounded-3xl border border-brand-100 bg-white p-6 shadow-xs" aria-labelledby="week-heading">
            <h2 id="week-heading" class="text-xl font-bold text-brand-900">{{ __('Posledných 7 dní') }}</h2>
            <p class="text-sm text-slate-600">{{ __('Stačí jedna lekcia alebo test denne a séria pokračuje.') }}</p>
            <ol class="mt-5 grid grid-cols-7 gap-1 sm:gap-2">
                @foreach ($week as $day)
                    <li class="flex flex-col items-center gap-2">
                        <span @class([
                            'flex aspect-square w-full max-w-10 items-center justify-center rounded-full sm:max-w-14',
                            'bg-linear-to-br from-orange-400 to-red-600 text-white shadow-lg shadow-orange-600/30' => $day['active'],
                            'border-2 border-dashed border-slate-300 text-slate-300' => ! $day['active'],
                        ])>
                            <x-icon name="fire" class="size-5 sm:size-7" />
                        </span>
                        <span @class(['text-[10px] font-bold uppercase sm:text-xs', 'text-brand-900' => $loop->last, 'text-slate-500' => ! $loop->last])>{{ $loop->last ? __('Dnes') : $day['date']->translatedFormat('D') }}</span>
                        <span class="sr-only">{{ $day['active'] ? __('aktívny deň') : __('bez aktivity') }}</span>
                    </li>
                @endforeach
            </ol>
        </section>

        <section aria-labelledby="badges-heading">
            <h2 id="badges-heading" class="text-2xl font-bold text-brand-900">{{ __('Odznaky') }}</h2>
            <p class="mb-4 text-slate-600">{{ __('Vidíte ich iba vy.') }}</p>

            <ul class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($badges as $badge)
                    @php
                        $awardedAt = $earned[$badge->id] ?? null;
                        $goal = $goals[$badge->key] ?? null;
                    @endphp
                    <li @class([
                        'flex flex-col items-center rounded-3xl border-2 p-6 text-center transition hover:-translate-y-1 hover:shadow-xl',
                        'border-amber-300 bg-linear-to-b from-amber-50 to-white shadow-lg shadow-amber-500/10' => $awardedAt,
                        'border-slate-200 bg-white' => ! $awardedAt,
                    ])>
                        <span @class([
                            'relative flex size-24 items-center justify-center rounded-full ring-8',
                            'bg-linear-to-br text-white shadow-lg ring-amber-100 '.($colours[$badge->key] ?? 'from-amber-300 to-amber-600') => $awardedAt,
                            'bg-slate-100 text-slate-400 ring-slate-50' => ! $awardedAt,
                        ])>
                            <x-icon :name="$badge->icon" class="size-12" />
                            @unless ($awardedAt)
                                <span class="absolute -right-1 -bottom-1 rounded-full bg-slate-600 p-1.5 text-white"><x-icon name="lock" class="size-4" /></span>
                            @endunless
                        </span>

                        <h3 class="mt-5 text-lg font-bold text-brand-900">{{ $badge->name }}</h3>
                        <p class="mt-1 flex-1 text-sm text-slate-600">{{ $badge->description }}</p>

                        @if ($awardedAt)
                            <p class="mt-4 rounded-full bg-amber-200 px-4 py-1.5 text-xs font-bold text-amber-950">{{ __('Získaný :date', ['date' => \Illuminate\Support\Carbon::parse($awardedAt)->translatedFormat('j. n. Y')]) }}</p>
                        @else
                            @if ($goal)
                                <div class="mt-4 w-full">
                                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-brand-500" style="width: {{ min(100, $goal[0] / $goal[1] * 100) }}%"></div>
                                    </div>
                                    <p class="mt-1 text-xs font-semibold text-slate-500 tabular-nums">{{ min($goal[0], $goal[1]) }} / {{ $goal[1] }}</p>
                                </div>
                            @endif
                            <p class="mt-3 rounded-full bg-brand-50 px-4 py-1.5 text-xs font-bold text-brand-700">{{ __('Odmena +:xp XP', ['xp' => $badge->xp_reward]) }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>

        <div class="grid items-start gap-6 lg:grid-cols-3">
            <section class="rounded-3xl border border-brand-100 bg-white p-6 shadow-xs lg:col-span-2" aria-labelledby="history-heading">
                <h2 id="history-heading" class="text-xl font-bold text-brand-900">{{ __('Posledné body') }}</h2>
                <ul class="mt-4 flex flex-col gap-2">
                    @forelse ($history as $transaction)
                        @php [$label, $icon] = $reasons[$transaction->reason] ?? [$transaction->reason, 'sparkles']; @endphp
                        <li class="flex items-center gap-2 rounded-2xl bg-brand-50/60 p-3 sm:gap-4">
                            <span class="rounded-xl bg-white p-2.5 text-brand-700 shadow-xs max-[379px]:hidden"><x-icon :name="$icon" class="size-5" /></span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-semibold text-brand-900">{{ $label }}</span>
                                <span class="block text-xs text-slate-500">{{ $transaction->created_at->translatedFormat('j. n. Y') }}</span>
                            </span>
                            <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs whitespace-nowrap sm:px-3 sm:text-sm font-bold text-emerald-800 tabular-nums">+{{ $transaction->amount }} XP</span>
                        </li>
                    @empty
                        <li class="rounded-2xl border-2 border-dashed border-slate-200 p-6 text-center">
                            <p class="text-slate-600">{{ __('Zatiaľ žiadne body. Dokončite kapitolu alebo test!') }}</p>
                            <x-link-button :href="route('employee.courses.index')" class="mt-4">{{ __('Moje kurzy') }}</x-link-button>
                        </li>
                    @endforelse
                </ul>
            </section>

            <section class="rounded-3xl bg-brand-900 p-6 text-white shadow-lg" aria-labelledby="rules-heading">
                <h2 id="rules-heading" class="text-xl font-bold">{{ __('Za čo sú body') }}</h2>
                <dl class="mt-4 flex flex-col divide-y divide-white/10">
                    @foreach ([
                        [__('Dokončená lekcia'), Points::XP_CHAPTER],
                        [__('Úspešný test'), Points::XP_QUIZ_PASSED],
                        [__('Test bez chyby navyše'), Points::XP_PERFECT],
                        [__('Dokončený kurz'), Points::XP_COURSE],
                        [__('Certifikát'), Points::XP_CERTIFICATE],
                    ] as [$label, $amount])
                        <div class="flex justify-between gap-3 py-3">
                            <dt class="text-brand-100">{{ $label }}</dt>
                            <dd class="font-bold text-amber-300 tabular-nums">+{{ $amount }} XP</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        </div>
    </div>
</x-layouts::app>

{{-- Keys 1-9 choose an answer, arrows move between questions. --}}
<div x-data="{
        reviewing: false,
        key(event) {
            if (this.reviewing || event.ctrlKey || event.metaKey || event.altKey || ['SELECT', 'TEXTAREA'].includes(event.target.tagName) || ['text', 'number'].includes(event.target.type)) return;
            if (/^[1-9]$/.test(event.key)) { this.$root.querySelectorAll('[data-option]')[event.key - 1]?.click(); }
            if (event.key === 'ArrowRight' && event.target.type !== 'radio') { this.$root.querySelector('[data-next]')?.click(); }
            if (event.key === 'ArrowLeft' && event.target.type !== 'radio') { this.$root.querySelector('[data-previous]')?.click(); }
        },
    }"
    @keydown.window="key($event)" @keydown.escape.window="reviewing = false"
    class="mx-auto flex max-w-3xl flex-col gap-5">
    @php $total = $questions->count(); @endphp

    <header class="rounded-3xl bg-linear-to-br from-brand-900 via-brand-700 to-brand-600 p-5 text-white shadow-xl shadow-brand-900/20 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="min-w-0">
                <p class="text-xs font-bold tracking-widest text-brand-200 uppercase">{{ __('Pokus č. :n', ['n' => $attempt->attempt_number]) }}</p>
                <h1 class="text-xl font-bold">{{ $attempt->quiz->title }}</h1>
            </div>

            @if ($secondsRemaining !== null)
                <div
                    x-data="{
                        left: {{ $secondsRemaining }},
                        submitted: false,
                        init() {
                            const timer = setInterval(() => {
                                this.left = Math.max(0, this.left - 1);
                                if (this.left === 0 && ! this.submitted) { this.submitted = true; clearInterval(timer); $wire.submit(); }
                            }, 1000);
                        },
                        get label() {
                            const m = Math.floor(this.left / 60), s = this.left % 60;
                            return `${m}:${String(s).padStart(2, '0')}`;
                        },
                    }"
                    wire:ignore.self
                    class="flex items-center gap-2 rounded-2xl px-4 py-2 text-lg font-bold tabular-nums"
                    :class="left <= 60 ? 'bg-rose-600 animate-pulse' : 'bg-white/15'"
                    role="timer" aria-live="off"
                >
                    <x-icon name="clock" class="size-5" />
                    <span x-text="label">{{ intdiv($secondsRemaining, 60) }}:{{ str_pad((string) ($secondsRemaining % 60), 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="sr-only">{{ __('zostávajúci čas') }}</span>
                </div>
            @endif
        </div>

        <div class="mt-4 flex items-center gap-3">
            <div class="h-2.5 flex-1 overflow-hidden rounded-full bg-white/15" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $total }}" aria-valuenow="{{ $answeredCount }}" aria-label="{{ __('Zodpovedané otázky') }}">
                <div class="h-full rounded-full bg-linear-to-r from-accent to-emerald-400 transition-all duration-500" style="width: {{ $total ? $answeredCount / $total * 100 : 0 }}%"></div>
            </div>
            <span class="text-sm font-semibold tabular-nums">{{ __('Zodpovedané :done z :total', ['done' => $answeredCount, 'total' => $total]) }}</span>
        </div>
    </header>

    {{-- Question navigator --}}
    <nav aria-label="{{ __('Prehľad otázok') }}" class="flex flex-wrap justify-center gap-2">
        @foreach ($questions as $index => $item)
            @php $answered = $this->isAnswered($responses[$item['question_id']] ?? []); @endphp
            <button type="button" wire:click="goTo({{ $index }})" wire:key="nav-{{ $item['question_id'] }}"
                @if ($index === $current) aria-current="step" @endif
                @class([
                    'size-10 cursor-pointer rounded-full text-sm font-bold transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600',
                    'bg-brand-600 text-white shadow-lg ring-4 ring-brand-200' => $index === $current,
                    'bg-emerald-500 text-white' => $index !== $current && $answered,
                    'bg-white text-slate-600 ring-1 ring-slate-200' => $index !== $current && ! $answered,
                ])>
                {{ $index + 1 }}<span class="sr-only">{{ $answered ? __('(zodpovedaná)') : __('(nezodpovedaná)') }}</span>
            </button>
        @endforeach
    </nav>

    @if ($question)
        @php $qid = $question['question_id']; $type = $question['type']; @endphp

        <section wire:key="question-{{ $qid }}" class="quiz-in rounded-3xl border border-brand-100 bg-white p-6 shadow-xl shadow-brand-900/5 sm:p-9" aria-labelledby="question-title-{{ $qid }}">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <p class="rounded-full bg-brand-50 px-4 py-1.5 text-sm font-bold text-brand-700">{{ __('Otázka :n z :total', ['n' => $current + 1, 'total' => $total]) }}</p>
                <p class="text-sm font-medium text-slate-500">{{ $type->label() }} · {{ trans_choice('{1} :count bod|[2,4] :count body|[0,*] :count bodov', (int) ceil($question['points']), ['count' => rtrim(rtrim(number_format($question['points'], 2, ',', ''), '0'), ',')]) }}</p>
            </div>

            @if ($type !== \App\Enums\QuestionType::FillBlank)
                <h2 id="question-title-{{ $qid }}" class="text-xl leading-8 font-bold whitespace-pre-line text-brand-900 sm:text-2xl sm:leading-9">{{ $question['body'] }}</h2>
            @else
                <h2 id="question-title-{{ $qid }}" class="sr-only">{{ __('Doplňte chýbajúce slová') }}</h2>
            @endif

            @if ($question['has_image'])
                <img src="{{ route('questions.image', $qid) }}" alt="{{ __('Obrázok k otázke') }}" class="mt-5 max-h-80 rounded-2xl">
            @endif

            <div class="mt-6">
                @switch($type)
                    @case(\App\Enums\QuestionType::SingleChoice)
                    @case(\App\Enums\QuestionType::TrueFalse)
                    @case(\App\Enums\QuestionType::MultipleChoice)
                        @php $multiple = $type === \App\Enums\QuestionType::MultipleChoice; @endphp
                        <fieldset>
                            <legend @class(['sr-only' => ! $multiple, 'mb-3 text-sm font-medium text-slate-600' => $multiple])>{{ $multiple ? __('Označte všetky správne odpovede.') : __('Vyberte jednu odpoveď') }}</legend>
                            <div @class(['grid gap-3', 'sm:grid-cols-2' => $type === \App\Enums\QuestionType::TrueFalse])>
                                @foreach ($question['options'] as $option)
                                    <label wire:key="opt-{{ $option['id'] }}" data-option class="group flex cursor-pointer items-center gap-4 rounded-2xl border-2 border-slate-200 p-4 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md has-checked:border-brand-600 has-checked:bg-brand-50 has-checked:shadow-md has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-brand-600">
                                        @if ($multiple)
                                            <input type="checkbox" value="{{ $option['id'] }}" wire:model.live="responses.{{ $qid }}.selected" class="peer sr-only">
                                        @else
                                            <input type="radio" name="q-{{ $qid }}" value="{{ $option['id'] }}" wire:model.live="responses.{{ $qid }}.selected.0" class="peer sr-only">
                                        @endif
                                        <span aria-hidden="true" @class(['flex size-10 shrink-0 items-center justify-center bg-slate-100 font-bold text-slate-600 transition peer-checked:bg-brand-600 peer-checked:text-white', 'rounded-xl' => $multiple, 'rounded-full' => ! $multiple])>{{ chr(65 + $loop->index) }}</span>
                                        <span class="flex-1 leading-7 text-slate-800">{{ $option['body'] }}</span>
                                        <x-icon name="check-circle" class="size-6 shrink-0 text-brand-600 opacity-0 transition peer-checked:opacity-100" />
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        @break

                    @case(\App\Enums\QuestionType::ShortAnswer)
                        <label for="answer-{{ $qid }}" class="block text-sm font-medium text-slate-700">{{ __('Vaša odpoveď') }}</label>
                        <input id="answer-{{ $qid }}" type="text" maxlength="500" autocomplete="off" wire:model.live.debounce.700ms="responses.{{ $qid }}.text"
                               class="mt-2 block w-full rounded-2xl border-2 border-slate-200 px-4 py-3 text-lg focus:border-brand-600 focus:outline-none">
                        @break

                    @case(\App\Enums\QuestionType::FillBlank)
                        <p class="text-xl leading-12 text-slate-900">
                            @foreach ($question['segments'] as $segment)
                                @if (preg_match('/^\[\[(\d{1,2})\]\]$/', $segment, $m))
                                    <label for="blank-{{ $qid }}-{{ $m[1] }}" class="sr-only">{{ __('Medzera :n', ['n' => $m[1]]) }}</label>
                                    <input id="blank-{{ $qid }}-{{ $m[1] }}" type="text" maxlength="500" autocomplete="off"
                                           wire:model.live.debounce.700ms="responses.{{ $qid }}.blanks.{{ $m[1] }}"
                                           class="mx-1 inline-block w-40 rounded-xl border-2 border-slate-300 px-3 py-1 text-base focus:border-brand-600 focus:outline-none">
                                @else
                                    <span class="whitespace-pre-line">{{ $segment }}</span>
                                @endif
                            @endforeach
                        </p>
                        @break

                    @case(\App\Enums\QuestionType::Matching)
                        <div class="flex flex-col gap-3">
                            @foreach ($question['left'] as $left)
                                <div wire:key="pair-{{ $left['id'] }}" class="grid gap-2 rounded-2xl border-2 border-slate-200 p-4 sm:grid-cols-2 sm:items-center">
                                    <label for="pair-{{ $qid }}-{{ $left['id'] }}" class="font-semibold text-slate-800">{{ $left['body'] }}</label>
                                    <select id="pair-{{ $qid }}-{{ $left['id'] }}" wire:model.live="responses.{{ $qid }}.pairs.{{ $left['id'] }}"
                                            class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2">
                                        <option value="">{{ __('— vyberte —') }}</option>
                                        @foreach ($question['right'] as $right)
                                            <option value="{{ $right['id'] }}">{{ $right['body'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                        </div>
                        @break
                @endswitch
            </div>
        </section>

        <div class="flex items-center justify-between gap-3">
            <x-button type="button" variant="secondary" data-previous wire:click="goTo({{ $current - 1 }})" :disabled="$current === 0">
                <x-icon name="chevron-left" class="size-4" />{{ __('Predchádzajúca') }}
            </x-button>

            @if ($current < $total - 1)
                <x-button type="button" data-next wire:click="goTo({{ $current + 1 }})" class="px-7">
                    {{ __('Ďalšia') }}<x-icon name="chevron-right" class="size-4" />
                </x-button>
            @else
                <x-button type="button" x-on:click="reviewing = true" class="whitespace-nowrap sm:px-7">
                    <x-icon name="check" class="size-4" />{{ __('Odovzdať test') }}
                </x-button>
            @endif
        </div>

        <p class="text-center text-xs text-slate-500">
            <span wire:loading.remove>{{ __('Odpovede sa ukladajú automaticky.') }}</span>
            <span wire:loading>{{ __('Ukladám…') }}</span>
            <span class="hidden sm:inline">{{ __('Odpoveď vyberiete aj klávesami 1 – 9.') }}</span>
        </p>

        {{-- Last look before handing in --}}
        <div x-show="reviewing" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-brand-950/70 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="review-title">
            <div @click.outside="reviewing = false" class="w-full max-w-md rounded-3xl bg-white p-7 text-center shadow-2xl">
                <span @class(['mx-auto flex size-16 items-center justify-center rounded-full', 'bg-emerald-100 text-emerald-700' => $answeredCount >= $total, 'bg-amber-100 text-amber-800' => $answeredCount < $total])>
                    <x-icon :name="$answeredCount >= $total ? 'check' : 'alert'" class="size-8" />
                </span>
                <h2 id="review-title" class="mt-4 text-2xl font-bold text-brand-900">{{ __('Odovzdať test?') }}</h2>
                @if ($answeredCount < $total)
                    <p class="mt-2 text-slate-600">{{ __('Bez odpovede zostávajú otázky:') }}</p>
                    <div class="mt-3 flex flex-wrap justify-center gap-2">
                        @foreach ($questions as $index => $item)
                            @unless ($this->isAnswered($responses[$item['question_id']] ?? []))
                                <button type="button" wire:key="missing-{{ $item['question_id'] }}" wire:click="goTo({{ $index }})" @click="reviewing = false" class="size-10 cursor-pointer rounded-full bg-amber-100 font-bold text-amber-900 hover:bg-amber-200">{{ $index + 1 }}</button>
                            @endunless
                        @endforeach
                    </div>
                @else
                    <p class="mt-2 text-slate-600">{{ __('Zodpovedali ste všetky otázky. Po odovzdaní už odpovede nezmeníte.') }}</p>
                @endif
                <div class="mt-6 flex justify-center gap-3">
                    <x-button type="button" variant="secondary" x-on:click="reviewing = false">{{ __('Vrátiť sa') }}</x-button>
                    <x-button type="button" wire:click="submit" wire:loading.attr="disabled">{{ __('Áno, odovzdať') }}</x-button>
                </div>
            </div>
        </div>
    @endif
</div>

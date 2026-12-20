
{{-- Inbox simulation: three e-mails to assess, answered entirely in the browser --}}
@php
    $mails = [
        [
            'sender' => 'Mzdové oddelenie', 'address' => 'mzdy@vasafirma-portal.example', 'time' => '08:12',
            'subject' => 'Aktualizácia účtu pre výplatu',
            'body' => ['Dobrý deň,', 'z dôvodu zmeny mzdového systému je potrebné ešte dnes potvrdiť číslo vášho účtu. Bez potvrdenia nebude výplata za tento mesiac odoslaná.'],
            'link' => ['Potvrdiť číslo účtu', 'http://vasafirma-portal.example/prihlasenie'], 'file' => null, 'scam' => true,
            'findings' => ['Doména vasafirma-portal.example nepatrí vašej firme.', 'Termín „ešte dnes“ a hrozba nevyplatenia vytvárajú nátlak.', 'Odkaz vedie na prihlasovaciu stránku mimo firemných systémov.'],
        ],
        [
            'sender' => 'IT podpora', 'address' => 'podpora@vasafirma.example', 'time' => '09:40',
            'subject' => 'Plánovaná údržba v piatok',
            'body' => ['Dobrý deň,', 'v piatok od 18:00 do 20:00 bude z dôvodu údržby nedostupný dochádzkový systém. Z vašej strany nie je potrebný žiadny krok.'],
            'link' => null, 'file' => null, 'scam' => false,
            'findings' => ['Odosielateľ používa firemnú doménu vasafirma.example.', 'Správa nežiada heslo, platbu ani kliknutie na odkaz.', 'Nevytvára nátlak a oznamuje bežnú prevádzkovú informáciu.'],
        ],
        [
            'sender' => 'Peter Novák, riaditeľ', 'address' => 'peter.novak.riaditel@posta-zdarma.example', 'time' => '11:05',
            'subject' => 'Súrna úhrada faktúry',
            'body' => ['Som na rokovaní a nemôžem telefonovať.', 'Uhraďte priloženú faktúru do hodiny na nový účet dodávateľa. Vec je dôverná, s nikým ju neriešte.'],
            'link' => null, 'file' => 'faktura_2026.pdf.exe', 'scam' => true,
            'findings' => ['Riaditeľ píše zo súkromnej bezplatnej schránky.', 'Príloha „.pdf.exe“ je spustiteľný program, nie dokument.', 'Naliehavosť a zákaz overenia sú typické pre podvod s falošným nadriadeným.'],
        ],
    ];
@endphp
<section class="bg-[linear-gradient(to_bottom,white,var(--color-brand-50)_14rem,var(--color-brand-50)_calc(100%-14rem),white)] py-24 lg:py-32" aria-labelledby="test-nadpis">
    <div class="mx-auto max-w-6xl px-5 sm:px-8" x-data="{ active: 0, answers: [null, null, null], correct: @js(array_column($mails, 'scam')) }">
        <div class="reveal flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div>
                <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-rose-600 uppercase"><span class="h-0.5 w-10 bg-rose-600"></span>{{ __('Vyskúšajte si to') }}</p>
                <h2 id="test-nadpis" class="font-display mt-4 text-4xl font-bold tracking-tight text-brand-900 sm:text-5xl">{{ __('Spoznáte podvod?') }}</h2>
            </div>
            <p class="max-w-md leading-7 text-slate-600">{{ __('Pracujete vo firme s doménou vasafirma.example. Posúďte tri správy z doručenej pošty tak, ako by ste to urobili v práci.') }}</p>
        </div>

        <div class="reveal mt-12 overflow-hidden rounded-2xl border border-brand-200 bg-white shadow-2xl shadow-brand-900/10">
            <div class="flex items-center justify-between gap-4 bg-linear-to-r from-brand-900 to-brand-600 px-5 py-3.5 text-sm text-white">
                <p class="flex items-center gap-2.5 font-semibold"><x-icon name="mail" class="size-4" />{{ __('Simulácia doručenej pošty') }}</p>
                <p class="whitespace-nowrap text-brand-100 tabular-nums">{{ __('Posúdené') }} <span x-text="answers.filter(a => a !== null).length">0</span> / 3</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-[19rem_minmax(0,1fr)]">
                <ul class="border-b border-brand-100 bg-slate-50 lg:border-r lg:border-b-0">
                    @foreach ($mails as $i => $mail)
                        <li class="border-b border-brand-100 last:border-b-0">
                            <button type="button" class="block w-full border-l-4 px-5 py-4 text-left transition" @click="active = {{ $i }}" :aria-current="active === {{ $i }}"
                                    :class="active === {{ $i }} ? 'border-rose-600 bg-white' : 'border-transparent hover:bg-white'">
                                <span class="flex items-baseline justify-between gap-3">
                                    <span class="truncate text-sm font-bold text-brand-900">{{ __($mail['sender']) }}</span>
                                    <span class="text-xs text-slate-500 tabular-nums">{{ $mail['time'] }}</span>
                                </span>
                                <span class="mt-1 block truncate text-sm text-slate-600">{{ __($mail['subject']) }}</span>
                                <span x-show="answers[{{ $i }}] !== null" x-cloak class="mt-2 inline-block rounded px-2 py-0.5 text-xs font-semibold"
                                      :class="answers[{{ $i }}] === correct[{{ $i }}] ? 'bg-brand-100 text-brand-700' : 'bg-rose-100 text-rose-700'"
                                      x-text="answers[{{ $i }}] === correct[{{ $i }}] ? @js(__('Správne posúdené')) : @js(__('Nesprávne posúdené'))"></span>
                            </button>
                        </li>
                    @endforeach
                </ul>

                <div class="min-w-0">
                    @foreach ($mails as $i => $mail)
                        <article x-show="active === {{ $i }}" @if ($i > 0) x-cloak @endif class="p-5 sm:p-8">
                            <h3 class="text-xl font-bold text-brand-900">{{ __($mail['subject']) }}</h3>
                            <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 border-b border-brand-100 pb-4 text-sm">
                                <dt class="text-slate-500">{{ __('Od:') }}</dt>
                                <dd class="break-all text-slate-800"><span class="font-semibold">{{ __($mail['sender']) }}</span> &lt;{{ $mail['address'] }}&gt;</dd>
                                <dt class="text-slate-500">{{ __('Komu:') }}</dt>
                                <dd class="text-slate-800">ja@vasafirma.example</dd>
                            </dl>

                            <div class="mt-5 flex flex-col gap-3 leading-7 text-slate-700">
                                @foreach ($mail['body'] as $paragraph)
                                    <p>{{ __($paragraph) }}</p>
                                @endforeach
                            </div>

                            @if ($mail['link'])
                                <p class="mt-5"><span class="font-semibold text-blue-700 underline">{{ __($mail['link'][0]) }}</span></p>
                                <p class="mt-1 font-mono text-xs break-all text-slate-500">{{ $mail['link'][1] }}</p>
                            @endif
                            @if ($mail['file'])
                                <p class="mt-5 inline-flex items-center gap-3 rounded-lg border border-brand-200 px-4 py-2.5 text-sm font-semibold text-brand-900"><x-icon name="document" class="size-5 text-brand-500" />{{ $mail['file'] }}</p>
                            @endif

                            <div x-show="answers[{{ $i }}] === null" class="mt-8 flex flex-col gap-3 border-t border-brand-100 pt-5 sm:flex-row">
                                <button type="button" class="inline-flex items-center justify-center gap-2 rounded-lg bg-rose-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose-700" @click="answers[{{ $i }}] = true">
                                    <x-icon name="alert" class="size-4" />{{ __('Nahlásiť ako phishing') }}
                                </button>
                                <button type="button" class="inline-flex items-center justify-center gap-2 rounded-lg border border-brand-200 px-5 py-3 text-sm font-semibold text-brand-900 transition hover:border-brand-600 hover:bg-brand-50" @click="answers[{{ $i }}] = false">
                                    <x-icon name="check" class="size-4" />{{ __('Dôveryhodná správa') }}
                                </button>
                            </div>

                            <div role="status">
                                <div x-show="answers[{{ $i }}] !== null" x-cloak x-transition.duration.400ms class="mt-8 rounded-xl border-l-4 bg-slate-50 p-5 {{ $mail['scam'] ? 'border-rose-600' : 'border-brand-600' }}">
                                    <p class="text-xs font-bold tracking-widest text-slate-500 uppercase">{{ __('Rozbor správy') }}</p>
                                    <p class="mt-1 font-bold {{ $mail['scam'] ? 'text-rose-600' : 'text-brand-700' }}">{{ $mail['scam'] ? __('Ide o phishing') : __('Správa je dôveryhodná') }}</p>
                                    <ul class="mt-3 flex flex-col gap-2 text-sm leading-6 text-slate-700">
                                        @foreach ($mail['findings'] as $finding)
                                            <li class="flex items-start gap-2.5"><x-icon :name="$mail['scam'] ? 'alert' : 'check'" class="mt-1 size-4 {{ $mail['scam'] ? 'text-rose-600' : 'text-brand-600' }}" />{{ __($finding) }}</li>
                                        @endforeach
                                    </ul>
                                    @if ($i < count($mails) - 1)
                                        <button type="button" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-600 hover:underline" @click="active = {{ $i + 1 }}">{{ __('Ďalšia správa') }}<x-icon name="chevron-right" class="size-4" /></button>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div role="status">
                <div x-show="answers.every(a => a !== null)" x-cloak x-transition.duration.500ms class="flex flex-col gap-4 border-t border-brand-100 bg-brand-50 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                    <p class="font-bold text-brand-900">{{ __('Správne posúdené správy:') }} <span x-text="answers.filter((a, i) => a === correct[i]).length"></span> / 3</p>
                    <a href="{{ route('site.contact') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-800">
                        {{ __('Chcem školenie pre tím') }}<x-icon name="chevron-right" class="size-4" />
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

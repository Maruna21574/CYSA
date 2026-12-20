{{-- Lesson body. Every HTML string here comes from content sanitized on write by App\Support\ContentSanitizer. --}}
<article class="flex flex-col gap-5">
    @foreach ($sections as $section)
        @switch($section['type'])
            @case('intro')
                <div class="lesson-card lesson-lead prose-content">{!! $section['html'] !!}</div>
                @break

            @case('story')
                <section id="{{ $section['anchor'] }}" class="relative scroll-mt-24 overflow-hidden rounded-3xl bg-linear-to-br from-brand-900 via-brand-700 to-brand-500 p-6 text-white shadow-xl shadow-brand-900/20 sm:p-8">
                    <span class="absolute -top-10 -right-10 size-40 rounded-full border-[14px] border-white/10" aria-hidden="true"></span>
                    <h2 class="flex items-center gap-3 text-xl font-bold">
                        <span class="rounded-2xl bg-white/15 p-2.5"><x-icon name="users" class="size-6" /></span>{{ $section['title'] }}
                    </h2>
                    <div class="mt-4 flex flex-col gap-3 text-[1.0625rem] leading-8 text-brand-50">{!! $section['html'] !!}</div>
                </section>
                @break

            @case('do')
            @case('dont')
                <section id="{{ $section['anchor'] }}" @class([
                    'lesson-list scroll-mt-24 rounded-3xl border p-6 sm:p-7',
                    'lesson-list-do border-emerald-200 bg-emerald-50 text-emerald-950' => $section['type'] === 'do',
                    'lesson-list-dont border-rose-200 bg-rose-50 text-rose-950' => $section['type'] === 'dont',
                ])>
                    <h2 class="mb-4 text-xl font-bold">{{ $section['title'] }}</h2>
                    {!! $section['html'] !!}
                </section>
                @break

            @case('myths')
                <section id="{{ $section['anchor'] }}" class="flex scroll-mt-24 flex-col gap-3">
                    <header>
                        <h2 class="text-2xl font-bold text-brand-900">{{ $section['title'] }}</h2>
                        <p class="text-sm text-slate-600">{{ __('Tipnite si a hneď uvidíte, či máte pravdu.') }}</p>
                    </header>
                    @foreach ($section['cards'] as $card)
                        <div x-data="{ pick: null, fact: {{ $card['fact'] ? 'true' : 'false' }} }" class="rounded-3xl border border-brand-100 bg-white p-5 shadow-lg shadow-brand-900/5 sm:p-6">
                            <p class="text-lg font-semibold text-brand-900">{!! $card['statement'] !!}</p>
                            <div class="mt-4 flex flex-wrap gap-2" x-show="pick === null">
                                <button type="button" @click="pick = false" class="cursor-pointer rounded-full border-2 border-rose-200 px-6 py-2 text-sm font-bold text-rose-700 transition hover:-translate-y-0.5 hover:border-rose-600 hover:bg-rose-600 hover:text-white">{{ __('Mýtus') }}</button>
                                <button type="button" @click="pick = true" class="cursor-pointer rounded-full border-2 border-emerald-200 px-6 py-2 text-sm font-bold text-emerald-700 transition hover:-translate-y-0.5 hover:border-emerald-600 hover:bg-emerald-600 hover:text-white">{{ __('Fakt') }}</button>
                            </div>
                            <div x-show="pick !== null" x-cloak x-transition class="mt-4 rounded-2xl p-4" :class="pick === fact ? 'bg-emerald-50' : 'bg-amber-50'" role="status">
                                <p class="font-bold" :class="pick === fact ? 'text-emerald-800' : 'text-amber-900'">
                                    <span x-text="pick === fact ? @js(__('Správne!')) : @js(__('Tentoraz nie.'))"></span>
                                    {{ $card['fact'] ? __('Je to fakt.') : __('Je to mýtus.') }}
                                </p>
                                <p class="mt-1 text-slate-700">{!! $card['explanation'] !!}</p>
                            </div>
                        </div>
                    @endforeach
                </section>
                @break

            @case('think')
                <section id="{{ $section['anchor'] }}" class="flex scroll-mt-24 gap-4 rounded-3xl border border-amber-200 bg-amber-50 p-6 sm:p-7">
                    <span class="h-fit rounded-2xl bg-amber-200 p-2.5 text-amber-900"><x-icon name="question" class="size-6" /></span>
                    <div>
                        <h2 class="text-xl font-bold text-amber-950">{{ $section['title'] }}</h2>
                        <div class="mt-2 text-lg leading-8 text-amber-950">{!! $section['html'] !!}</div>
                    </div>
                </section>
                @break

            @case('remember')
                <aside class="rounded-3xl border-l-8 border-rose-600 bg-white p-6 shadow-lg shadow-brand-900/5 sm:p-7">
                    <p class="text-xs font-bold tracking-widest text-rose-600 uppercase">{{ __('Zapamätajte si') }}</p>
                    <div class="mt-2 text-xl leading-8 font-semibold text-brand-900">{!! $section['html'] !!}</div>
                </aside>
                @break

            @case('sources')
                <section id="{{ $section['anchor'] }}" class="lesson-sources scroll-mt-24">
                    <h2 class="mb-3 text-lg font-bold text-brand-900">{{ $section['title'] }}</h2>
                    {!! $section['html'] !!}
                </section>
                @break

            @default
                <section id="{{ $section['anchor'] }}" class="lesson-card prose-content scroll-mt-24">
                    <h2>{{ $section['title'] }}</h2>
                    {!! $section['html'] !!}
                </section>
        @endswitch
    @endforeach
</article>

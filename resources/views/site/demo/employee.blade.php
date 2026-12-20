{{-- Screens of the employee. State and logic: resources/js/demo.js --}}
<div x-show="role === 'employee'">
    {{-- Dashboard --}}
    <div x-show="screen === 'home'">
        <div class="rounded-2xl bg-linear-to-br from-brand-900 via-brand-700 to-brand-600 p-5 text-white sm:p-6">
            <h2 class="text-2xl font-bold tracking-tight">{{ __('Vitajte') }} 👋</h2>
            <p class="mt-1 text-sm text-brand-100">{{ __('Tu nájdete svoje kurzy, testy a výsledky.') }}</p>
            <div class="mt-5 flex flex-wrap items-center gap-5">
                <p><span class="block text-xs font-bold tracking-widest text-brand-200 uppercase">{{ __('Level') }}</span><span class="text-4xl font-bold" x-text="level()"></span></p>
                <div class="min-w-40 flex-1">
                    <p class="mb-1 text-sm font-semibold"><span x-text="xp()"></span> XP</p>
                    <div class="h-2.5 overflow-hidden rounded-full bg-white/25"><div class="h-full rounded-full bg-white transition-all duration-700" :style="`width: ${xp() % 100}%`"></div></div>
                </div>
            </div>
        </div>

        <h3 class="mt-6 text-lg font-bold text-brand-900">{{ __('Moje kurzy') }}</h3>
        <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <template x-for="(item, index) in courses" :key="item.title">
                <article class="flex min-w-0 flex-col overflow-hidden rounded-2xl border border-brand-100 bg-white shadow-lg shadow-brand-900/5">
                    <img :src="item.cover" alt="" class="aspect-2/1 w-full object-cover">
                    <div class="flex flex-1 flex-col gap-3 p-4">
                        <h4 class="font-bold text-brand-900" x-text="item.title"></h4>
                        <div class="mt-auto">
                            <p class="mb-1 flex justify-between text-xs font-semibold text-slate-500"><span x-text="passed(index) ? @js(__('Dokončený')) : @js(__('Prebieha'))"></span><span x-text="progress(index) + ' %'"></span></p>
                            <div class="h-2 overflow-hidden rounded-full bg-brand-50"><div class="h-full rounded-full transition-all duration-700" :class="passed(index) ? 'bg-green-600' : 'bg-accent'" :style="`width: ${progress(index)}%`"></div></div>
                        </div>
                        <button type="button" class="rounded-full bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-800" @click="openCourse(index)" x-text="passed(index) ? @js(__('Zopakovať kurz')) : (progress(index) ? @js(__('Pokračovať')) : @js(__('Začať kurz')))"></button>
                    </div>
                </article>
            </template>
        </div>
    </div>

    {{-- Course: lessons as steps, the final test unlocks after all of them --}}
    <div x-show="screen === 'course'" x-cloak>
        <button type="button" class="text-sm font-semibold text-slate-600 hover:text-rose-600" @click="open('home')">← {{ __('Moje kurzy') }}</button>
        <h2 class="mt-3 text-2xl font-bold tracking-tight text-brand-900" x-text="courses[course].title"></h2>
        <ol class="mt-5 flex flex-col gap-3">
            <template x-for="(item, index) in courses[course].lessons" :key="course + '-' + index">
                <li>
                    <button type="button" class="flex w-full items-center gap-4 rounded-2xl border border-brand-100 bg-white p-4 text-left shadow-sm hover:border-brand-600" @click="openLesson(index)">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full font-bold text-white" :class="done[course].includes(index) ? 'bg-green-600' : 'bg-brand-600'" x-text="done[course].includes(index) ? '✓' : index + 1"></span>
                        <span class="min-w-0 flex-1 font-semibold text-brand-900" x-text="item.title"></span>
                        <span class="shrink-0 text-sm font-semibold text-rose-600" x-text="done[course].includes(index) ? @js(__('Zopakovať')) : @js(__('Študovať'))"></span>
                    </button>
                </li>
            </template>
        </ol>

        <div class="mt-6 rounded-2xl p-5 sm:p-6" :class="unlocked(course) ? 'bg-brand-600 text-white' : 'border-2 border-dashed border-brand-200 bg-white text-brand-900'">
            <h3 class="text-lg font-bold">{{ __('Záverečný test') }}</h3>
            <p class="mt-1 text-sm" x-text="unlocked(course) ? @js(__('Máte prejdené všetky lekcie. Na úspech treba aspoň 70 %.')) : @js(__('Test sa odomkne po preštudovaní všetkých lekcií.'))"></p>
            <p x-show="results[course] !== null" class="mt-2 text-sm font-bold"><span>{{ __('Najlepší výsledok:') }}</span> <span x-text="results[course] + ' %'"></span></p>
            <button type="button" class="mt-4 rounded-full bg-rose-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-rose-700 disabled:cursor-not-allowed disabled:bg-slate-300" :disabled="!unlocked(course)" @click="startQuiz()" x-text="unlocked(course) ? @js(__('Spustiť test')) : @js(__('Zamknuté'))"></button>
        </div>
    </div>

    {{-- Lesson --}}
    <div x-show="screen === 'lesson'" x-cloak>
        <button type="button" class="text-sm font-semibold text-slate-600 hover:text-rose-600" @click="open('course')">← {{ __('Späť na kurz') }}</button>
        <article class="mt-3 rounded-2xl bg-white p-5 shadow-sm sm:p-8">
            <p class="text-xs font-bold tracking-widest text-rose-600 uppercase"><span>{{ __('Lekcia') }}</span> <span x-text="lesson + 1"></span> / <span x-text="courses[course].lessons.length"></span></p>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-brand-900" x-text="courses[course].lessons[lesson]?.title"></h2>
            <template x-for="paragraph in courses[course].lessons[lesson]?.text ?? []" :key="paragraph">
                <p class="mt-4 leading-8 text-slate-700" x-text="paragraph"></p>
            </template>
            <p class="mt-6 rounded-2xl bg-brand-50 p-4 font-semibold text-brand-900" x-text="courses[course].lessons[lesson]?.tip"></p>
            <button type="button" class="mt-6 rounded-full bg-brand-600 px-6 py-3 text-sm font-bold text-white hover:bg-brand-800" @click="finishLesson()">{{ __('Mám prečítané') }} →</button>
        </article>
    </div>

    {{-- Test, one question at a time --}}
    <div x-show="screen === 'quiz'" x-cloak>
        <template x-if="screen === 'quiz'">
            <div class="rounded-2xl bg-white p-5 shadow-sm sm:p-8">
                <p class="text-sm font-semibold text-slate-500"><span>{{ __('Otázka') }}</span> <span x-text="quiz.at + 1"></span> / <span x-text="courses[course].questions.length"></span></p>
                <div class="mt-2 h-2 overflow-hidden rounded-full bg-brand-50"><div class="h-full rounded-full bg-accent transition-all" :style="`width: ${((quiz.at + 1) / courses[course].questions.length) * 100}%`"></div></div>
                <h2 class="mt-5 text-xl font-bold text-brand-900" x-text="question().text"></h2>
                <p x-show="question().correct.length > 1" class="mt-1 text-sm text-slate-500">{{ __('Môže byť viac správnych odpovedí.') }}</p>
                <ul class="mt-5 flex flex-col gap-3">
                    <template x-for="(option, index) in question().options" :key="quiz.at + '-' + index">
                        <li>
                            <button type="button" class="flex w-full items-center gap-3 rounded-2xl border-2 p-4 text-left font-medium transition" @click="choose(index)" :aria-pressed="quiz.chosen.includes(index)"
                                    :class="quiz.checked && question().correct.includes(index) ? 'border-green-600 bg-green-50' : (quiz.checked && quiz.chosen.includes(index) ? 'border-rose-600 bg-rose-50' : (quiz.chosen.includes(index) ? 'border-brand-600 bg-brand-50' : 'border-brand-100 hover:border-brand-400'))">
                                <span class="flex size-8 shrink-0 items-center justify-center rounded-lg text-sm font-bold" :class="quiz.chosen.includes(index) ? 'bg-brand-600 text-white' : 'bg-brand-50 text-brand-900'" x-text="'ABCD'[index]"></span>
                                <span class="min-w-0" x-text="option"></span>
                            </button>
                        </li>
                    </template>
                </ul>
                <div x-show="quiz.checked" class="mt-5 rounded-2xl border-l-4 bg-slate-50 p-4" :class="isRight() ? 'border-green-600' : 'border-rose-600'" role="status">
                    <p class="font-bold" :class="isRight() ? 'text-green-700' : 'text-rose-600'" x-text="isRight() ? @js(__('Správne!')) : @js(__('Nie celkom.'))"></p>
                    <p class="mt-1 text-sm leading-6 text-slate-700" x-text="question().why"></p>
                </div>
                <button type="button" x-show="!quiz.checked" :disabled="!quiz.chosen.length" class="mt-6 rounded-full bg-brand-600 px-6 py-3 text-sm font-bold text-white hover:bg-brand-800 disabled:bg-slate-300" @click="check()">{{ __('Skontrolovať') }}</button>
                <button type="button" x-show="quiz.checked" class="mt-6 rounded-full bg-brand-600 px-6 py-3 text-sm font-bold text-white hover:bg-brand-800" @click="next()" x-text="quiz.at < courses[course].questions.length - 1 ? @js(__('Ďalšia otázka')) : @js(__('Vyhodnotiť test'))"></button>
            </div>
        </template>
    </div>

    {{-- Result --}}
    <div x-show="screen === 'result'" x-cloak class="rounded-2xl bg-white p-8 text-center shadow-sm">
        <p class="text-6xl font-bold tracking-tight" :class="quiz.score >= 70 ? 'text-green-600' : 'text-rose-600'" x-text="quiz.score + ' %'"></p>
        <h2 class="mt-3 text-2xl font-bold text-brand-900" x-text="quiz.score >= 70 ? @js(__('Test ste zvládli')) : @js(__('Tentoraz to nevyšlo'))"></h2>
        <p class="mt-2 text-slate-600" x-text="quiz.score >= 70 ? @js(__('Certifikát nájdete v menu Certifikáty.')) : @js(__('Prečítajte si vysvetlenia a skúste to znova.'))"></p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <button type="button" class="rounded-full border-2 border-brand-600 px-5 py-2.5 text-sm font-bold text-brand-600" @click="startQuiz()">{{ __('Skúsiť znova') }}</button>
            <button type="button" class="rounded-full bg-rose-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-rose-700" @click="switchRole('admin')">{{ __('Pozrieť, čo vidí firma') }} →</button>
        </div>
    </div>

    {{-- Badges --}}
    <div x-show="screen === 'badges'" x-cloak>
        <h2 class="text-2xl font-bold tracking-tight text-brand-900">{{ __('Moje úspechy') }}</h2>
        <ul class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <template x-for="badge in badges()" :key="badge.name">
                <li class="flex items-center gap-4 rounded-2xl border p-4" :class="badge.earned ? 'border-brand-600 bg-white shadow-lg shadow-brand-900/5' : 'border-dashed border-brand-200'">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-full" :class="badge.earned ? 'bg-rose-600 text-white' : 'bg-brand-100 text-brand-400'"><x-icon name="trophy" class="size-6" /></span>
                    <span class="min-w-0"><span class="block font-bold text-brand-900" x-text="badge.name"></span><span class="text-sm text-slate-600" x-text="badge.text"></span></span>
                </li>
            </template>
        </ul>
    </div>

    {{-- Certificates --}}
    <div x-show="screen === 'certificates'" x-cloak>
        <h2 class="text-2xl font-bold tracking-tight text-brand-900">{{ __('Certifikáty') }}</h2>
        <div class="mt-5 flex flex-col gap-5">
            <template x-for="(item, index) in courses" :key="item.title">
                <div x-show="passed(index)" class="rounded-2xl border-4 border-double border-brand-200 bg-white p-6 text-center sm:p-10">
                    <p class="text-xs font-bold tracking-widest text-rose-600 uppercase">{{ __('Certifikát o absolvovaní · ukážka') }}</p>
                    <p class="mt-4 text-2xl font-bold text-brand-900">{{ __('Vaše meno') }}</p>
                    <p class="mt-2 text-slate-600">{{ __('úspešne absolvoval(a) kurz') }}</p>
                    <p class="mt-1 text-lg font-bold text-brand-900" x-text="item.title"></p>
                </div>
            </template>
            <p x-show="!courses.some((item, index) => passed(index))" class="rounded-2xl border-2 border-dashed border-brand-200 bg-white p-8 text-center text-slate-600">{{ __('Zatiaľ žiadny certifikát. Dokončite kurz a zvládnite test.') }}</p>
        </div>
    </div>
</div>

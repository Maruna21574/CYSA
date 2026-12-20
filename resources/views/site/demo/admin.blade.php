{{-- Screens of the company administrator. State and logic: resources/js/demo.js --}}
<div x-show="role === 'admin'" x-cloak>
    {{-- Overview --}}
    <div x-show="screen === 'home'">
        <div class="rounded-2xl bg-linear-to-br from-brand-900 via-brand-700 to-brand-600 p-5 text-white sm:p-6">
            <h2 class="text-2xl font-bold tracking-tight">{{ __('Prehľad firmy') }}</h2>
            <p class="mt-1 text-sm text-brand-100">{{ __('Kto má školenie splnené a kde treba pridať.') }}</p>
        </div>

        <dl class="mt-4 grid grid-cols-2 gap-3 xl:grid-cols-4">
            @foreach ([['Zamestnanci', 'everyone().length'], ['Splnilo všetko', 'finished()'], ['Priemerné plnenie', "average(everyone(), 'progress') + ' %'"], ['Priemer testov', "average(everyone(), 'score') + ' %'"]] as [$label, $value])
                <div class="min-w-0 rounded-2xl border border-brand-100 bg-white p-4 shadow-sm">
                    <dt class="text-xs font-semibold text-slate-500">{{ __($label) }}</dt>
                    <dd class="mt-1 text-3xl font-bold tracking-tight text-brand-900" x-text="{{ $value }}"></dd>
                </div>
            @endforeach
        </dl>

        <div class="mt-4 rounded-2xl bg-white p-5 shadow-sm">
            <h3 class="font-bold text-brand-900">{{ __('Plnenie podľa oddelení') }}</h3>
            <ul class="mt-4 flex flex-col gap-4">
                <template x-for="name in departments" :key="name">
                    <li>
                        <p class="flex justify-between text-sm font-semibold text-slate-700"><span x-text="name"></span><span x-text="departmentProgress(name) + ' %'"></span></p>
                        <div class="mt-1.5 h-3 overflow-hidden rounded-full bg-brand-50"><div class="h-full rounded-full transition-all duration-700" :class="departmentProgress(name) >= 80 ? 'bg-brand-600' : (departmentProgress(name) >= 50 ? 'bg-accent' : 'bg-rose-500')" :style="`width: ${departmentProgress(name)}%`"></div></div>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    {{-- Employees --}}
    <div x-show="screen === 'people'">
        <h2 class="text-2xl font-bold tracking-tight text-brand-900">{{ __('Zamestnanci') }}</h2>

        <form class="mt-4 flex flex-col gap-2 rounded-2xl bg-white p-4 shadow-sm sm:flex-row" @submit.prevent="addPerson()">
            <label class="sr-only" for="demo-name">{{ __('Meno nového zamestnanca') }}</label>
            <input id="demo-name" type="text" maxlength="40" x-model="newPerson.name" placeholder="{{ __('Meno nového zamestnanca') }}" class="min-w-0 flex-1 rounded-xl border border-brand-200 px-3.5 py-2.5 text-base sm:text-sm">
            <label class="sr-only" for="demo-department">{{ __('Oddelenie') }}</label>
            <select id="demo-department" x-model="newPerson.department" class="rounded-xl border border-brand-200 bg-white px-3.5 py-2.5 text-base sm:text-sm">
                <template x-for="name in departments" :key="name"><option :value="name" x-text="name"></option></template>
            </select>
            <button type="submit" class="rounded-full bg-rose-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-rose-700">{{ __('Pridať') }}</button>
        </form>

        <div class="mt-4 flex flex-col gap-2 sm:flex-row">
            <label class="sr-only" for="demo-search">{{ __('Hľadať') }}</label>
            <input id="demo-search" type="search" x-model="search" placeholder="{{ __('Hľadať podľa mena…') }}" class="min-w-0 flex-1 rounded-xl border border-brand-200 bg-white px-3.5 py-2.5 text-base sm:text-sm">
            <label class="sr-only" for="demo-filter">{{ __('Stav') }}</label>
            <select id="demo-filter" x-model="filter" class="rounded-xl border border-brand-200 bg-white px-3.5 py-2.5 text-base sm:text-sm">
                <option value="all">{{ __('Všetci') }}</option>
                <option value="done">{{ __('Splnené') }}</option>
                <option value="open">{{ __('Nesplnené') }}</option>
            </select>
        </div>

        <ul class="mt-4 flex flex-col gap-2">
            <template x-for="(person, index) in listed()" :key="person.name + index">
                <li class="flex flex-wrap items-center gap-x-4 gap-y-2 rounded-2xl border bg-white p-3" :class="person.me ? 'border-rose-600' : 'border-brand-100'">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-sm font-bold text-brand-600" x-text="person.me ? 'VY' : initials(person.name)"></span>
                    <span class="min-w-0 flex-1 basis-40"><span class="block font-semibold break-words text-brand-900" x-text="person.name"></span><span class="text-xs text-slate-500" x-text="person.department + ' · ' + person.seen"></span></span>
                    <span class="w-28">
                        <span class="block text-xs font-semibold text-slate-500" x-text="@js(__('Plnenie')) + ' ' + person.progress + ' %'"></span>
                        <span class="mt-1 block h-2 overflow-hidden rounded-full bg-brand-50"><span class="block h-full rounded-full" :class="person.progress === 100 ? 'bg-green-600' : 'bg-accent'" :style="`width: ${person.progress}%`"></span></span>
                    </span>
                    <span class="w-20 text-sm font-bold text-brand-900" x-text="person.score === null ? '—' : person.score + ' %'"></span>
                    <span class="w-28 text-right">
                        <span x-show="person.progress === 100" class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700">{{ __('Splnené') }}</span>
                        <button type="button" x-show="person.progress < 100" :disabled="reminded.includes(person.name)" class="rounded-full border border-brand-200 px-3 py-1.5 text-xs font-bold text-brand-600 hover:border-brand-600 disabled:text-slate-400" @click="remind(person)" x-text="reminded.includes(person.name) ? @js(__('Odoslané')) : @js(__('Pripomenúť'))"></button>
                    </span>
                </li>
            </template>
        </ul>
        <p x-show="!listed().length" class="mt-4 text-center text-sm text-slate-500">{{ __('Nikto nezodpovedá hľadaniu.') }}</p>
    </div>

    {{-- Course assignment --}}
    <div x-show="screen === 'courses'">
        <h2 class="text-2xl font-bold tracking-tight text-brand-900">{{ __('Kurzy') }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ __('Kliknutím priradíte kurz oddeleniu.') }}</p>
        <ul class="mt-4 flex flex-col gap-3">
            <template x-for="(item, course) in courses" :key="item.title">
                <li class="flex flex-col gap-4 rounded-2xl border border-brand-100 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
                    <img :src="item.cover" alt="" class="aspect-2/1 w-full rounded-xl object-cover sm:w-40">
                    <div class="min-w-0 flex-1">
                        <h3 class="font-bold text-brand-900" x-text="item.title"></h3>
                        <p class="text-sm text-slate-500"><span x-text="item.lessons.length"></span> {{ __('lekcie') }} · <span x-text="item.questions.length"></span> {{ __('otázky v teste') }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <template x-for="(name, department) in departments" :key="name">
                                <button type="button" class="rounded-full border px-3 py-1.5 text-xs font-bold transition" @click="assign(course, department)" :aria-pressed="assigned[course][department]"
                                        :class="assigned[course][department] ? 'border-brand-600 bg-brand-600 text-white' : 'border-brand-200 text-brand-900'" x-text="(assigned[course][department] ? '✓ ' : '+ ') + name"></button>
                            </template>
                        </div>
                    </div>
                </li>
            </template>
        </ul>
    </div>

    {{-- Analytics --}}
    <div x-show="screen === 'analytics'">
        <h2 class="text-2xl font-bold tracking-tight text-brand-900">{{ __('Analytika') }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ __('Porovnanie vstupného a výstupného testu.') }}</p>
        <ul class="mt-4 flex flex-col gap-3">
            <template x-for="[topic, before, after] in topics" :key="topic">
                <li class="rounded-2xl bg-white p-4 shadow-sm">
                    <p class="flex justify-between gap-3 font-bold text-brand-900"><span x-text="topic"></span><span class="text-green-700" x-text="'+' + (after - before) + ' %'"></span></p>
                    <template x-for="[label, value, color] in [[@js(__('Vstup')), before, 'bg-brand-300'], [@js(__('Výstup')), after, 'bg-brand-600']]" :key="label">
                        <div class="mt-2 flex items-center gap-3 text-xs font-semibold text-slate-500">
                            <span class="w-12" x-text="label"></span>
                            <span class="h-3 flex-1 overflow-hidden rounded-full bg-brand-50"><span class="block h-full rounded-full" :class="color" :style="`width: ${value}%`"></span></span>
                            <span class="w-10 text-right" x-text="value + ' %'"></span>
                        </div>
                    </template>
                </li>
            </template>
        </ul>
    </div>
</div>

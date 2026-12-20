<x-layouts::app :title="__('Administrácia systému')">
    <x-page-header :title="__('Administrácia systému')" :description="__('Využitie platformy a bezpečnostné udalosti.')" />

    <nav aria-label="{{ __('Rýchle akcie') }}" class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            [route('admin.organizations.create'), 'building', __('Nová organizácia')],
            [route('users.create'), 'users', __('Nový používateľ')],
            [route('admin.audit-logs.index'), 'document', __('Audit log')],
            [route('admin.settings.edit'), 'adjustments', __('Nastavenia')],
        ] as [$url, $icon, $label])
            <a href="{{ $url }}" class="group flex items-center gap-3 rounded-2xl border border-brand-100 bg-white p-3 text-sm font-bold text-brand-900 shadow-md shadow-brand-900/5 transition hover:border-brand-600 hover:bg-brand-600 hover:text-white focus-visible:outline-2 focus-visible:outline-brand-600">
                <span class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-rose-600 group-hover:text-white"><x-icon :name="$icon" class="size-5" /></span>
                {{ $label }}
            </a>
        @endforeach
    </nav>

    <div class="stat-grid mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat color="emerald" :label="__('Organizácie')" :value="$organizations" :hint="__(':n aktívnych', ['n' => $activeOrganizations])" icon="building" />
        <x-stat color="violet" :label="__('Používatelia')" :value="$usersByRole->sum()" :hint="__(':n aktívnych za 30 dní', ['n' => $activeUsers])" icon="users" />
        <x-stat color="amber" :label="__('Kurzy / testy')" :value="$courses.' / '.$quizzes" icon="book" />
        <x-stat color="rose" :label="__('Odovzdané testy')" :value="$attempts" :hint="__(':n certifikátov', ['n' => $certificates])" icon="shield" />
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-3">
        <x-card :title="__('Aktivita – odovzdané testy za 14 dní')" class="lg:col-span-2">
            @if ($activity->sum() === 0)
                <div class="flex h-44 flex-col items-center justify-center gap-3 rounded-xl bg-brand-50 text-center">
                    <x-icon name="chart" class="size-9 text-brand-300" />
                    <p class="text-sm font-semibold text-slate-600">{{ __('Za posledných 14 dní nikto neodovzdal test.') }}</p>
                </div>
            @else
                @php $max = $activity->max(); @endphp
                <div class="flex h-44 items-end gap-1.5 border-b border-brand-100" role="img" aria-label="{{ __('Graf počtu odovzdaných testov po dňoch') }}">
                    @foreach ($activity as $day => $count)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-1" title="{{ \Illuminate\Support\Carbon::parse($day)->translatedFormat('j. n.') }}: {{ $count }}">
                            <span class="text-xs font-bold tabular-nums text-brand-900">{{ $count ?: '' }}</span>
                            <div class="w-full rounded-t-md bg-linear-to-t from-brand-600 to-accent" style="height: {{ max(3, $count / $max * 120) }}px"></div>
                            <span class="pb-1 text-[11px] text-slate-500">{{ \Illuminate\Support\Carbon::parse($day)->format('j.') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>

        <x-card :title="__('Používatelia podľa rolí')">
            @foreach ($usersByRole as $role => $count)
                <div class="flex justify-between border-b border-slate-100 py-2 text-sm last:border-0"><span>{{ $role }}</span><span class="font-semibold tabular-nums">{{ $count }}</span></div>
            @endforeach
        </x-card>
    </div>

    <x-card :title="__('Posledné bezpečnostné udalosti')" class="mt-6">
        @forelse ($securityEvents as $event)
            <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 py-2 text-sm last:border-0">
                <x-badge :color="in_array($event->action, ['auth.lockout', 'auth.account_blocked']) ? 'red' : 'amber'">{{ \App\Enums\AuditAction::tryFrom($event->action)?->label() ?? $event->action }}</x-badge>
                <span class="flex-1 text-slate-700">{{ $event->user?->name ?? ($event->metadata['email'] ?? '—') }}</span>
                <span class="font-mono text-xs text-slate-500">{{ $event->ip_address }}</span>
                <span class="text-xs text-slate-500">{{ $event->created_at->translatedFormat('j. n. Y H:i') }}</span>
            </div>
        @empty
            <p class="text-sm text-slate-500">{{ __('Žiadne udalosti.') }}</p>
        @endforelse
        @if (Route::has('admin.audit-logs.index'))
            <a href="{{ route('admin.audit-logs.index') }}" class="mt-3 inline-block text-sm font-medium text-brand-700 hover:underline">{{ __('Celý audit log') }}</a>
        @endif
    </x-card>
</x-layouts::app>

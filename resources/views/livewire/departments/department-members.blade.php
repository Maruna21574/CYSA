<div class="grid gap-6 lg:grid-cols-3">
    <div class="flex flex-col gap-6 lg:col-span-2">
        <x-card :title="__('Školitelia') . ' (' . $trainers->count() . ')'">
            @forelse ($trainers as $trainer)
                <div wire:key="trainer-{{ $trainer->id }}" class="flex items-center justify-between gap-3 border-b border-slate-100 py-2 last:border-0">
                    <div class="flex min-w-0 items-center gap-3">
                        <x-avatar :name="$trainer->name" />
                        <div class="min-w-0">
                            <span class="block text-sm font-semibold break-words text-slate-900">{{ $trainer->name }}</span>
                            <span class="block truncate text-xs text-slate-500">{{ $trainer->email }}</span>
                        </div>
                    </div>
                    @if ($canManage)
                        <button type="button" wire:click="remove({{ $trainer->id }})" wire:confirm="{{ __('Odobrať :name z oddelenia?', ['name' => $trainer->name]) }}" class="text-sm font-medium text-red-700 hover:underline">
                            {{ __('Odobrať') }}<span class="sr-only"> {{ $trainer->name }}</span>
                        </button>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">{{ __('Oddelenie zatiaľ nemá priradeného školiteľa.') }}</p>
            @endforelse
        </x-card>

        <x-card :title="__('Zamestnanci') . ' (' . $employees->count() . ')'">
            @forelse ($employees as $employee)
                <div wire:key="employee-{{ $employee->id }}" class="flex items-center justify-between gap-3 border-b border-slate-100 py-2 last:border-0">
                    <div class="flex min-w-0 items-center gap-3">
                        <x-avatar :name="$employee->name" />
                        <div class="min-w-0">
                            <span class="block text-sm font-semibold break-words text-slate-900">{{ $employee->name }}</span>
                            <span class="block truncate text-xs text-slate-500">{{ $employee->email }}</span>
                        </div>
                    </div>
                    @if ($canManage)
                        <button type="button" wire:click="remove({{ $employee->id }})" wire:confirm="{{ __('Odobrať :name z oddelenia?', ['name' => $employee->name]) }}" class="text-sm font-medium text-red-700 hover:underline">
                            {{ __('Odobrať') }}<span class="sr-only"> {{ $employee->name }}</span>
                        </button>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">{{ __('Oddelenie zatiaľ nemá zamestnancov.') }}</p>
            @endforelse
        </x-card>
    </div>

    @if ($canManage)
        <x-card :title="__('Pridať do oddelenia')" class="h-fit">
            <div class="mb-3 flex rounded-lg bg-slate-100 p-1" role="radiogroup" aria-label="{{ __('Typ člena') }}">
                @foreach (['employee' => __('Zamestnanca'), 'trainer' => __('Školiteľa')] as $value => $label)
                    <label @class([
                        'flex-1 cursor-pointer rounded-md px-3 py-1.5 text-center text-sm font-medium has-focus-visible:outline-2 has-focus-visible:outline-brand-600',
                        'bg-white text-slate-900 shadow-xs' => $addRole === $value,
                        'text-slate-600' => $addRole !== $value,
                    ])>
                        <input type="radio" wire:model.live="addRole" value="{{ $value }}" class="sr-only">
                        {{ $label }}
                    </label>
                @endforeach
            </div>

            <x-search-input id="member-search" wire:model.live.debounce.300ms="search" :label="__('Hľadať podľa mena alebo e-mailu')" />

            <ul class="mt-3 flex flex-col gap-1" wire:loading.class="opacity-60">
                @forelse ($this->candidates as $candidate)
                    <li wire:key="candidate-{{ $candidate->id }}" class="flex items-center justify-between gap-2 rounded-lg px-2 py-1.5 hover:bg-slate-50">
                        <span class="text-sm">
                            <span class="block font-medium text-slate-900">{{ $candidate->name }}</span>
                            <span class="text-xs text-slate-500">{{ $candidate->email }}</span>
                        </span>
                        <button type="button" wire:click="add({{ $candidate->id }})" class="rounded-md bg-brand-50 px-2 py-1 text-xs font-semibold text-brand-700 hover:bg-brand-100">
                            {{ __('Pridať') }}<span class="sr-only"> {{ $candidate->name }}</span>
                        </button>
                    </li>
                @empty
                    <li class="px-2 py-3 text-sm text-slate-500">{{ __('Nenašli sa žiadni ďalší používatelia.') }}</li>
                @endforelse
            </ul>
        </x-card>
    @endif
</div>

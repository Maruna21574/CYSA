<div class="grid gap-6 lg:grid-cols-3">
    <x-card :title="__('Komu je kurz priradený')" class="lg:col-span-2">
        @forelse ($assignments as $assignment)
            <div wire:key="assignment-{{ $assignment->id }}" class="flex flex-wrap items-center gap-3 border-b border-slate-100 py-3 last:border-0">
                <span class="text-slate-500"><x-icon :name="$assignment->department_id ? 'squares' : 'users'" /></span>
                <div class="min-w-0 flex-1">
                    @if ($assignment->department)
                        <span class="block text-sm font-medium text-slate-900">{{ __('Oddelenie :name', ['name' => $assignment->department->name]) }}</span>
                        <span class="text-xs text-slate-500">{{ trans_choice('{0} bez zamestnancov|{1} :count zamestnanec|[2,4] :count zamestnanci|[5,*] :count zamestnancov', $assignment->department->employees_count, ['count' => $assignment->department->employees_count]) }}</span>
                    @else
                        <span class="block text-sm font-medium text-slate-900">{{ $assignment->user?->name }}</span>
                        <span class="text-xs text-slate-500">{{ $assignment->user?->email }}</span>
                    @endif
                </div>
                <div class="text-xs text-slate-600">
                    @if ($assignment->available_from)
                        <span class="block">{{ __('Od :date', ['date' => $assignment->available_from->translatedFormat('j. n. Y H:i')]) }}</span>
                    @endif
                    @if ($assignment->due_at)
                        <span class="block">{{ __('Termín :date', ['date' => $assignment->due_at->translatedFormat('j. n. Y H:i')]) }}</span>
                    @endif
                </div>
                <button type="button" wire:click="unassign({{ $assignment->id }})" wire:confirm="{{ __('Zrušiť toto priradenie?') }}" class="text-sm font-medium text-red-700 hover:underline">
                    {{ __('Zrušiť') }}
                </button>
            </div>
        @empty
            <p class="text-sm text-slate-500">{{ __('Kurz zatiaľ nie je priradený žiadnemu oddeleniu ani zamestnancovi.') }}</p>
        @endforelse
    </x-card>

    <div class="flex flex-col gap-4">
        <x-card :title="__('Termíny')" class="flex flex-col gap-3">
            <p class="text-xs text-slate-500">{{ __('Použijú sa pri ďalšom priradení. Obe polia sú nepovinné.') }}</p>
            <x-form.input name="availableFrom" id="available-from" type="datetime-local" :label="__('Sprístupniť od')" wire:model="availableFrom" />
            <x-form.input name="dueAt" id="due-at" type="datetime-local" :label="__('Termín dokončenia')" wire:model="dueAt" />
        </x-card>

        <x-card :title="__('Priradiť oddeleniu')">
            <form wire:submit="assignDepartment" class="flex flex-col gap-3">
                <div>
                    <label for="assign-department" class="sr-only">{{ __('Oddelenie') }}</label>
                    <select id="assign-department" wire:model="departmentId" class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        <option value="">{{ __('— vyberte oddelenie —') }}</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                    @error('departmentId') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <x-button>{{ __('Priradiť oddeleniu') }}</x-button>
            </form>
        </x-card>

        <x-card :title="__('Priradiť zamestnancovi')">
            <x-search-input id="assign-employee" wire:model.live.debounce.300ms="employeeSearch" :label="__('Hľadať zamestnanca (min. 2 znaky)')" />
            <ul class="mt-2 flex flex-col gap-1">
                @foreach ($this->employeeResults as $employee)
                    <li wire:key="employee-result-{{ $employee->id }}" class="flex items-center justify-between gap-2 rounded-lg px-2 py-1.5 hover:bg-slate-50">
                        <span class="text-sm"><span class="block font-medium">{{ $employee->name }}</span><span class="text-xs text-slate-500">{{ $employee->email }}</span></span>
                        <button type="button" wire:click="assignEmployee({{ $employee->id }})" class="rounded-md bg-brand-50 px-2 py-1 text-xs font-semibold text-brand-700 hover:bg-brand-100">{{ __('Priradiť') }}</button>
                    </li>
                @endforeach
            </ul>
        </x-card>
    </div>
</div>

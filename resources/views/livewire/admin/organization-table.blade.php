<div class="flex flex-col gap-4">
    <x-search-input wire:model.live.debounce.300ms="search" :label="__('Hľadať organizáciu')" :placeholder="__('Názov alebo mesto…')" />

    @if ($organizations->isEmpty())
        <x-empty-state icon="building" :title="__('Žiadne organizácie')" :description="$search ? __('Skúste upraviť hľadaný výraz.') : __('Zatiaľ nebola vytvorená žiadna organizácia.')" />
    @else
        <x-table.wrapper wire:loading.class="opacity-60">
            <thead class="bg-slate-50">
                <tr>
                    <x-table.th>{{ __('Firma / organizácia') }}</x-table.th>
                    <x-table.th class="text-right">{{ __('Zamestnanci') }}</x-table.th>
                    <x-table.th class="text-right">{{ __('Oddelenia') }}</x-table.th>
                    <x-table.th>{{ __('Stav') }}</x-table.th>
                    <x-table.th><span class="sr-only">{{ __('Akcie') }}</span></x-table.th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($organizations as $organization)
                    <tr wire:key="organization-{{ $organization->id }}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <x-avatar :name="$organization->name" />
                                <div>
                                    <span class="block font-semibold text-slate-900">{{ $organization->name }}</span>
                                    <span class="text-slate-500">{{ $organization->city }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $organization->users_count }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $organization->departments_count }}</td>
                        <td class="px-4 py-3">
                            @if ($organization->is_active)
                                <x-badge color="green">{{ __('Aktívna') }}</x-badge>
                            @else
                                <x-badge color="red">{{ __('Neaktívna') }}</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                                    <a href="{{ route('users.index', ['organization' => $organization->id]) }}" class="font-medium text-slate-600 hover:underline">
                                        {{ __('Zamestnanci') }}<span class="sr-only"> {{ $organization->name }}</span>
                                    </a>
                                <a href="{{ route('admin.organizations.edit', $organization) }}" class="font-medium text-brand-700 hover:underline">
                                    {{ __('Upraviť') }}<span class="sr-only"> {{ $organization->name }}</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table.wrapper>

        {{ $organizations->links() }}
    @endif
</div>

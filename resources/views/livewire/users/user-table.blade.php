<div class="flex flex-col gap-4">
    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end">
        <x-search-input wire:model.live.debounce.300ms="search" :label="__('Hľadať používateľa')" :placeholder="__('Meno, priezvisko alebo e-mail…')" />

        <div class="sm:w-44">
            <label for="filter-role" class="sr-only">{{ __('Rola') }}</label>
            <select id="filter-role" wire:model.live="role" class="block w-full rounded-xl border border-brand-200 bg-white px-3.5 py-2.5 text-sm shadow-xs focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
                <option value="">{{ __('Všetky roly') }}</option>
                @foreach ($this->roleOptions as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        @if ($this->organizationOptions && ! $organization)
            <div class="sm:w-56">
                <label for="filter-organization" class="sr-only">{{ __('Organizácia') }}</label>
                <select id="filter-organization" wire:model.live="organizationId" class="block w-full rounded-xl border border-brand-200 bg-white px-3.5 py-2.5 text-sm shadow-xs focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
                    <option value="">{{ __('Všetky organizácie') }}</option>
                    @foreach ($this->organizationOptions as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="sm:w-40">
            <label for="filter-status" class="sr-only">{{ __('Stav') }}</label>
            <select id="filter-status" wire:model.live="status" class="block w-full rounded-xl border border-brand-200 bg-white px-3.5 py-2.5 text-sm shadow-xs focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
                <option value="">{{ __('Všetky stavy') }}</option>
                <option value="active">{{ __('Aktívne') }}</option>
                <option value="inactive">{{ __('Deaktivované') }}</option>
            </select>
        </div>
    </div>

    @if ($users->isEmpty())
        <x-empty-state icon="users" :title="__('Žiadni používatelia')" :description="__('Skúste upraviť filtre alebo pridajte nového používateľa.')" />
    @else
        <x-table.wrapper wire:loading.class="opacity-60">
            <thead>
                <tr>
                    <x-table.th>{{ __('Meno') }}</x-table.th>
                    <x-table.th>{{ __('Rola') }}</x-table.th>
                    @if ($this->organizationOptions && ! $organization)
                        <x-table.th>{{ __('Organizácia') }}</x-table.th>
                    @endif
                    <x-table.th class="md:max-xl:hidden">{{ __('Posledné prihlásenie') }}</x-table.th>
                    <x-table.th>{{ __('Stav') }}</x-table.th>
                    <x-table.th><span class="sr-only">{{ __('Akcie') }}</span></x-table.th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($users as $user)
                    <tr wire:key="user-{{ $user->id }}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-sm font-bold text-brand-600" aria-hidden="true">{{ $user->initials() }}</span>
                                <div>
                                    <span class="block font-semibold text-brand-900">{{ $user->name }}</span>
                                    <span class="text-slate-500 md:max-xl:break-all">{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <x-badge :color="match ($user->role) { \App\Enums\UserRole::SuperAdmin => 'rose', \App\Enums\UserRole::OrganizationAdmin => 'navy', \App\Enums\UserRole::Trainer => 'blue', default => 'slate' }">{{ $user->role->label($user->organization) }}</x-badge>
                        </td>
                        @if ($this->organizationOptions && ! $organization)
                            <td class="px-4 py-3 text-slate-700">{{ $user->organization?->name ?? '—' }}</td>
                        @endif
                        <td class="px-4 py-3 whitespace-nowrap text-slate-600 md:max-xl:hidden">
                            {{ $user->last_login_at?->translatedFormat('j. n. Y H:i') ?? __('nikdy') }}
                        </td>
                        <td class="px-4 py-3">
                            @if ($user->is_active)
                                <x-badge color="green">{{ __('Aktívny') }}</x-badge>
                            @else
                                <x-badge color="red">{{ __('Deaktivovaný') }}</x-badge>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @php $action = 'flex size-9 items-center justify-center rounded-lg border border-brand-100 text-brand-600 transition hover:text-white focus-visible:outline-2 focus-visible:outline-brand-600'; @endphp
                            <div class="flex items-center justify-end gap-2">
                                @unless ($user->is(auth()->user()))
                                    <button type="button" wire:click="toggleActive({{ $user->id }})" title="{{ $user->is_active ? __('Deaktivovať') : __('Aktivovať') }}" class="{{ $action }} hover:border-rose-600 hover:bg-rose-600">
                                        <x-icon :name="$user->is_active ? 'lock' : 'check-circle'" class="size-4" />
                                        <span class="sr-only">{{ $user->is_active ? __('Deaktivovať') : __('Aktivovať') }} {{ $user->name }}</span>
                                    </button>
                                @endunless
                                @if ($user->is_active && ! $user->isSuperAdmin() && ! $user->is(auth()->user()))
                                    <form method="POST" action="{{ route('impersonation.start', $user) }}">
                                        @csrf
                                        <button type="submit" title="{{ __('Prepnúť') }}" class="{{ $action }} hover:border-brand-600 hover:bg-brand-600">
                                            <x-icon name="switch" class="size-4" />
                                            <span class="sr-only">{{ __('Prepnúť') }} {{ __('na účet') }} {{ $user->name }}</span>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('users.edit', $user) }}" title="{{ __('Upraviť') }}" class="{{ $action }} hover:border-brand-600 hover:bg-brand-600">
                                    <x-icon name="pencil" class="size-4" />
                                    <span class="sr-only">{{ __('Upraviť') }} {{ $user->name }}</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table.wrapper>

        {{ $users->links() }}
    @endif
</div>

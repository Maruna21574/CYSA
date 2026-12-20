@php
    $title = __('Organizácie');
    $description = __('Firmy a organizácie zapojené do platformy.');
@endphp

<x-layouts::app :title="$title">
    <x-page-header :title="$title" :description="$description">
        <x-slot:actions>
            <x-link-button :href="route('admin.organizations.create')">
                {{ __('Nová organizácia') }}
            </x-link-button>
        </x-slot:actions>
    </x-page-header>

    <livewire:admin.organization-table />
</x-layouts::app>

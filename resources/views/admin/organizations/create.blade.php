@php
    $title = __('Nová organizácia');
@endphp

<x-layouts::app :title="$title">
    <x-page-header :title="$title" :breadcrumbs="[
        ['label' => __('Organizácie'), 'url' => route('admin.organizations.index')],
        ['label' => $title],
    ]" />

    <form method="POST" action="{{ route('admin.organizations.store') }}" class="mx-auto w-full max-w-3xl">
        @include('admin.organizations._form')

        <div class="mt-4 flex gap-2">
            <x-button>{{ __('Vytvoriť organizáciu') }}</x-button>
            <x-link-button variant="secondary" :href="route('admin.organizations.index')">{{ __('Zrušiť') }}</x-link-button>
        </div>
    </form>
</x-layouts::app>

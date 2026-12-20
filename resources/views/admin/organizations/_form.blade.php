@csrf

<x-card class="flex flex-col gap-4">
    <x-form.input name="name" :label="__('Názov organizácie')" :value="$organization->name" required maxlength="255" />

    <x-form.input name="city" :label="__('Mesto')" :value="$organization->city" maxlength="255" />

    <x-form.input name="slug" :label="__('Skratka v URL')" :value="$organization->slug" :hint="__('Nepovinné – vytvorí sa automaticky z názvu.')" maxlength="255" />

    <x-form.checkbox name="is_active" :label="__('Organizácia je aktívna')" :hint="__('Používatelia neaktívnej organizácie sa nemôžu prihlásiť.')" :checked="$organization->is_active" />
</x-card>

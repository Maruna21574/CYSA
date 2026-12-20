@csrf

<x-card class="flex flex-col gap-4">
    <x-form.input name="name" :label="__('Názov organizácie')" :value="$school->name" required maxlength="255" />

    <x-form.input name="city" :label="__('Mesto')" :value="$school->city" maxlength="255" />

    <x-form.input name="slug" :label="__('Skratka v URL')" :value="$school->slug" :hint="__('Nepovinné – vytvorí sa automaticky z názvu.')" maxlength="255" />

    <x-form.checkbox name="is_active" :label="__('Organizácia je aktívna')" :hint="__('Používatelia neaktívnej organizácie sa nemôžu prihlásiť.')" :checked="$school->is_active" />
</x-card>

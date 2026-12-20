@csrf

<x-card class="flex flex-col gap-4">
    <x-form.input name="name" :label="__('Názov oddelenia')" :value="$department->name" :hint="__('Napríklad IT, Obchod alebo Účtovníctvo')" required maxlength="50" />
</x-card>

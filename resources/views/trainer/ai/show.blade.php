<x-layouts::app :title="__('AI návrhy otázok')">
    <x-page-header :title="__('AI návrhy otázok')" :description="$generation->sourceLabel()" :breadcrumbs="[
        ['label' => __('AI návrhy'), 'url' => route('trainer.ai.index')],
        ['label' => $generation->course->title, 'url' => route('trainer.courses.show', $generation->course)],
        ['label' => $generation->sourceLabel()],
    ]" />

    <livewire:trainer.ai-question-review :generation="$generation" />
</x-layouts::app>

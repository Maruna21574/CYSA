@props(['icon' => 'document', 'title', 'description' => null])

<div {{ $attributes->class('flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-brand-200 bg-white px-6 py-14 text-center') }}>
    <span class="mb-3 rounded-2xl bg-brand-600 p-4 text-white">
        <x-icon :name="$icon" class="size-6" />
    </span>
    <h3 class="text-base font-bold text-brand-900">{{ $title }}</h3>

    @if ($description)
        <p class="mt-1 max-w-md text-sm text-slate-600">{{ $description }}</p>
    @endif

    @if (! $slot->isEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>

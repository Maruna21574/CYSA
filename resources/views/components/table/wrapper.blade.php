{{-- Scrollable table container; horizontal scroll keeps wide tables usable on phones. --}}
<div {{ $attributes->class('table-cards relative overflow-x-auto rounded-2xl border border-brand-100 bg-white shadow-lg shadow-brand-900/5') }}>
    <table class="min-w-full divide-y divide-brand-100 text-sm [&_tbody_tr]:transition [&_tbody_tr:hover]:bg-brand-50/60">
        {{ $slot }}
    </table>
</div>
